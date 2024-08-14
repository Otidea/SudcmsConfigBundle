<?php

declare(strict_types=1);

namespace Otd\SudcmsConfigBundle\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Persistence\ObjectManager;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsBlocksStyles;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsMenu;
use Sulu\Bundle\MediaBundle\Entity\Collection;
use Sulu\Bundle\MediaBundle\Entity\CollectionInterface;
use Sulu\Bundle\MediaBundle\Entity\CollectionMeta;
use Sulu\Bundle\MediaBundle\Entity\File;
use Sulu\Bundle\MediaBundle\Entity\FileVersion;
use Sulu\Bundle\MediaBundle\Entity\FileVersionMeta;
use Sulu\Bundle\MediaBundle\Entity\Media;
use Sulu\Bundle\MediaBundle\Entity\MediaType;
use Sulu\Bundle\MediaBundle\Media\Storage\StorageInterface;
use Sulu\Bundle\SecurityBundle\Entity\User;
use Symfony\Component\Console\ConsoleEvents;
use Symfony\Component\Console\Event\ConsoleCommandEvent;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\Finder\Finder;
use Symfony\Component\HttpFoundation\File\UploadedFile;

#[AsEventListener(event: ConsoleEvents::COMMAND, method: 'init')]
class WebsiteSettingsFixtures extends Fixture implements FixtureGroupInterface
{
    private const LOCALES = ['en', 'fr'];

    private SymfonyStyle $io;
    private OutputInterface $output;

    public function init(ConsoleCommandEvent $event): void
    {
        $this->output = $event->getOutput();
        $this->io = new SymfonyStyle($event->getInput(), $this->output);
    }

    public function __construct(private readonly StorageInterface $storage)
    {
    }

    public static function getGroups(): array
    {
        return ['website_settings'];
    }

    public function load(ObjectManager $manager): void
    {
        // On récupère l'utilisateur otidea
        $user = $manager->getRepository(User::class)->findOneBy(['username' => 'otidea']) ?? $manager->getRepository(User::class)->findOneBy(['username' => 'Otidea']);

        if (!$user) {
            $this->io->warning('L\'utilisateur otidea n\'existe pas. Veuillez injecter les fixtures SULU.');

            return;
        }

        // Paramètres du menu
        $existingWebsiteSettingsMenu = $manager->getRepository(WebsiteSettingsMenu::class)->findAll();
        if (!$existingWebsiteSettingsMenu) {
            $this->menuSettings($manager);
        }

        // Dossier de médias pour les paramètres du site
        $websiteSettingsCollection = $manager->getRepository(Collection::class)->findOneBy(['key' => 'website_settings']);
        if (!$websiteSettingsCollection) {
            $websiteSettingsCollection = $this->mediaFolers($manager, 'website_settings', 'system_collections', ['en' => 'Website settings', 'fr' => 'Paramètres du site']);
        }

        // Dossier de médias pour les blocs
        $websiteSettingsBlockCollection = $manager->getRepository(Collection::class)->findOneBy(['key' => 'website_settings.blocks']);
        if (!$websiteSettingsBlockCollection) {
            $websiteSettingsBlockCollection = $this->mediaFolers($manager, 'website_settings.blocks', $websiteSettingsCollection->getKey(), ['en' => 'Blocks', 'fr' => 'Blocs']);
        }

        // Images pour les paramètres du site
        $this->createBlocksStyles($manager, $websiteSettingsBlockCollection, $user);
    }

    private function menuSettings(ObjectManager $manager): void
    {
        $websiteSettingsMenu = new WebsiteSettingsMenu();
        $websiteSettingsMenu->setAnimationMenu('right-to-left');
        $websiteSettingsMenu->setTypeMenu('burger');
        $websiteSettingsMenu->setActivateClickParentPageMenu(false);
        $websiteSettingsMenu->setNbChildInMenu(3);

        $manager->persist($websiteSettingsMenu);
        $manager->flush();
    }

    private function mediaFolers(ObjectManager $manager, $collectionKey, $parentCollectionKey, $locales): CollectionInterface
    {
        if (!empty($locales)) {
            $systemCollections = $manager->getRepository(Collection::class)->findOneBy(['key' => $parentCollectionKey]);

            $collection = new Collection();
            $collection->setKey($collectionKey);
            $collection->setDepth($systemCollections ? $systemCollections->getDepth() + 1 : 0);
            $collection->setParent($systemCollections ?? null);
            $collection->setType($systemCollections ? $systemCollections->getType() : 1);

            $manager->persist($collection);

            foreach ($locales as $locale => $title) {
                $collectionMeta = new CollectionMeta();
                $collectionMeta->setTitle($title);
                $collectionMeta->setLocale($locale);
                $collectionMeta->setCollection($collection);

                $manager->persist($collectionMeta);

                if ('en' === $locale) {
                    $collection->setDefaultMeta($collectionMeta);
                }
            }

            $manager->flush();
        } else {
            throw new \RuntimeException('Locales not found');
        }

        return $collection;
    }

    private function createBlocksStyles(
        ObjectManager $manager,
        CollectionInterface $collection,
        User $user,
    ): void {
        $finder = new Finder();
        $pattern = '/_block_(.*?)_\d+\./';
        $blockName = null;
        $addedBlocks = [];

        $this->purgeBlocksAndMedias($manager);

        $this->io->title('Initialisation des blocs...');

        foreach ($finder->files()->in(__DIR__ . '/images/blocks') as $file) {
            $finder = new Finder();

            if (\preg_match($pattern, $file->getBasename(), $matches)) {
                $blockName = $matches[1];
            }

            if (!$blockName || '_block_default' === $file->getBasename()) {
                $this->io->error('Le nom du bloc n\'a pas été trouvé pour l\'image "' . $file->getBasename() . '"');
            } else {
                $blockDirectory = __DIR__ . '/../../templates/common/blocks/' . $blockName;
                $twigFile = \pathinfo($file->getFilename(), \PATHINFO_FILENAME) . '.html.twig';

                if (!\is_dir($blockDirectory)) {
                    $this->io->error('Le dossier "' . $blockDirectory . '" n\'existe pas');
                } else {
                    // On vérifie si le fichier TWIG qui comporte le même nom que l'image existe
                    if ($finder->files()->in($blockDirectory)->name($twigFile)->count() > 0) {
                        $fileName = $file->getBasename();
                        $title = $file->getFilename();

                        if (!$manager->getRepository(FileVersion::class)->findOneBy(['name' => $fileName])) {
                            $media = $this->createMedia($manager, $user, $collection, $file, $fileName, $title);

                            $block = new WebsiteSettingsBlocksStyles();
                            $block->setCreator($user);
                            $block->setChanger($user);
                            $block->setTwigFile(\str_replace('.html.twig', '', $twigFile));
                            $block->setImage($media);
                            $block->setAnimation('none');
                            $block->setActive(false);

                            $manager->persist($block);

                            $addedBlocks[] = $twigFile;
                        }
                    } else {
                        $this->io->error('Le fichier TWIG "' . $twigFile . '" n\'existe pas pour l\'image "' . $file->getBasename() . '"');
                    }
                }
            }
        }

        $manager->flush();

        $this->io->success('Les blocs suivants ont été ajoutés :');
        $this->io->listing($addedBlocks);
    }

    private function createMedia(ObjectManager $manager, User $user, $collection, $fileInfo, $fileName, $title): Media
    {
        $uploadedFile = new UploadedFile($fileInfo->getPathname(), $fileName);

        try {
            $storageOptions = $this->storage->save(
                $uploadedFile->getPathname(),
                $fileName,
            );
        } catch (\Exception $e) {
            throw new \RuntimeException('Could not save file: ' . $e->getMessage());
        }

        $mediaType = $manager->getRepository(MediaType::class)->find(2);
        if (!$mediaType instanceof MediaType) {
            throw new \RuntimeException('MediaType "2" not found. Have you loaded the Sulu fixtures?');
        }

        $media = new Media();

        $file = new File();
        $file->setVersion(1)
            ->setMedia($media)
            ->setCreator($user)
            ->setChanger($user);

        $media->addFile($file)
            ->setType($mediaType)
            ->setCollection($collection);

        $fileVersion = new FileVersion();
        $fileVersion->setVersion($file->getVersion())
            ->setSize($uploadedFile->getSize())
            ->setName($fileName)
            ->setStorageOptions($storageOptions)
            ->setMimeType($uploadedFile->getMimeType() ?: 'image/jpeg')
            ->setFile($file)
            ->setCreator($user)
            ->setChanger($user);

        $file->addFileVersion($fileVersion);

        foreach (self::LOCALES as $locale) {
            $fileVersionMeta = new FileVersionMeta();
            $fileVersionMeta->setTitle($title)
                ->setDescription('')
                ->setLocale($locale)
                ->setFileVersion($fileVersion);

            $fileVersion->addMeta($fileVersionMeta);

            if ('en' === $locale) {
                $fileVersion->setDefaultMeta($fileVersionMeta);
            }

            $manager->persist($fileVersionMeta);
        }

        $manager->persist($fileVersion);

        $manager->persist($media);

        return $media;
    }

    private function purgeBlocksAndMedias(ObjectManager $manager): void
    {
        $this->io->title('Purge des blocs et des médias...');

        $blocks = $manager->getRepository(WebsiteSettingsBlocksStyles::class)->findAll();
        foreach ($blocks as $block) {
            // TODO: Vérification des dépendances

            $manager->remove($block->getImage());
            $manager->remove($block);
        }

        $manager->flush();

        $this->io->success('Les blocs et les médias ont été purgés');
    }
}
