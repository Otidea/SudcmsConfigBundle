<?php

namespace Otd\SudcmsConfigBundle\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ObjectManager;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsBlocksStyles;
use Sulu\Bundle\ActivityBundle\Application\Collector\DomainEventCollectorInterface;
use Sulu\Bundle\MediaBundle\Domain\Event\MediaRemovedEvent;
use Sulu\Bundle\MediaBundle\Entity\Collection;
use Sulu\Bundle\MediaBundle\Entity\CollectionInterface;
use Sulu\Bundle\MediaBundle\Entity\CollectionMeta;
use Sulu\Bundle\MediaBundle\Entity\File;
use Sulu\Bundle\MediaBundle\Entity\FileVersion;
use Sulu\Bundle\MediaBundle\Entity\FileVersionMeta;
use Sulu\Bundle\MediaBundle\Entity\Media;
use Sulu\Bundle\MediaBundle\Entity\MediaInterface;
use Sulu\Bundle\MediaBundle\Entity\MediaType;
use Sulu\Bundle\MediaBundle\Media\FormatManager\FormatManagerInterface;
use Sulu\Bundle\MediaBundle\Media\Storage\StorageInterface;
use Sulu\Bundle\MediaBundle\Media\TypeManager\TypeManagerInterface;
use Sulu\Bundle\SecurityBundle\Entity\User;
use Symfony\Component\Console\Output\ConsoleOutput;
use Symfony\Component\Finder\Finder;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class BlocksFixtures extends Fixture implements FixtureGroupInterface
{
    public function __construct(
        private readonly DomainEventCollectorInterface $domainEventCollector,
        private readonly EntityManagerInterface $em,
        private readonly FormatManagerInterface $formatManager,
        private readonly StorageInterface $storage,
        protected readonly TypeManagerInterface $typeManager,
    ) {
    }

    public static function getGroups(): array
    {
        return ['blocks'];
    }

    public function load(ObjectManager $manager): void
    {
        $output = new ConsoleOutput();

        // On récupère l'utilisateur otidea
        $user = $manager->getRepository(User::class)->findOneBy(['username' => 'otidea']) ?? $manager->getRepository(
            User::class,
        )->findOneBy(['username' => 'Otidea']);

        if (!$user) {
            $output->writeln(
                '<error>L\'utilisateur otidea n\'existe pas. Veuillez injecter les fixtures SULU.</error>',
            );

            return;
        }

        $locales = \explode(',', $_ENV['LOCALES']);

        // Dossier de médias pour les paramètres du site
        $websiteSettingsCollection = $manager->getRepository(Collection::class)->findOneBy(
            ['key' => 'website_settings'],
        );
        if (!$websiteSettingsCollection) {
            $websiteSettingsCollection = $this->mediaFolers(
                $manager,
                'website_settings',
                'system_collections',
                ['en' => 'Website settings', 'fr' => 'Paramètres du site'],
            );
        }

        // Dossier de médias pour les blocs
        $websiteSettingsBlockCollection = $manager->getRepository(Collection::class)->findOneBy(
            ['key' => 'website_settings.blocks'],
        );
        if (!$websiteSettingsBlockCollection) {
            $websiteSettingsBlockCollection = $this->mediaFolers(
                $manager,
                'website_settings.blocks',
                $websiteSettingsCollection->getKey(),
                ['en' => 'Blocks', 'fr' => 'Blocs'],
            );
        }

        // Images pour les paramètres du site
        $this->createBlocksStyles($manager, $websiteSettingsBlockCollection, $user, $locales);
    }

    private function mediaFolers(
        ObjectManager $manager,
        $collectionKey,
        $parentCollectionKey,
        $translations,
    ): CollectionInterface {
        if (!empty($translations)) {
            $systemCollections = $manager->getRepository(Collection::class)->findOneBy(['key' => $parentCollectionKey]);

            $collection = new Collection();
            $collection->setKey($collectionKey);
            $collection->setDepth($systemCollections ? $systemCollections->getDepth() + 1 : 0);
            $collection->setParent($systemCollections ?? null);
            $collection->setType($systemCollections ? $systemCollections->getType() : 1);

            $manager->persist($collection);

            $defaultMeta = null;

            foreach ($translations as $locale => $title) {
                $collectionMeta = new CollectionMeta();
                $collectionMeta->setTitle($title);
                $collectionMeta->setLocale($locale);
                $collectionMeta->setCollection($collection);

                $manager->persist($collectionMeta);

                if ('en' === $locale) {
                    $collection->setDefaultMeta($collectionMeta);
                }

                if (null === $defaultMeta) {
                    $defaultMeta = $collectionMeta;
                }
            }

            $collection->setDefaultMeta($defaultMeta);

            $manager->flush();
        } else {
            throw new \RuntimeException('Translations not found');
        }

        return $collection;
    }

    private function createBlocksStyles(
        ObjectManager $manager,
        CollectionInterface $collection,
        User $user,
        $locales,
    ): void {
        $output = new ConsoleOutput();
        $finder = new Finder();
        $pattern = '/_block_(.*?)_\d+\./';
        $blockName = null;
        $addedBlocks = [];
        $updatedBlocks = [];

        // TODO: purge blocks and medias - vérifier les dépendances avant de mettre en production
        // $this->purgeBlocksAndMedias($manager);

        $output->writeln('Initialisation des blocs...');

        $finder->files()->in(__DIR__ . '/images/blocks')->sortByName();

        foreach ($finder as $file) {
            $finder = new Finder();

            if (\preg_match($pattern, $file->getBasename(), $matches)) {
                $blockName = $matches[1];
            }

            if (!$blockName || '_block_default' === $file->getBasename()) {
                $output->writeln(
                    '<error>Le nom du bloc n\'a pas été trouvé pour l\'image "' . $file->getBasename() . '"</error>',
                );
            } else {
                $blockDirectory = __DIR__ . '/../../templates/blocks/' . $blockName;
                $twigFile = \pathinfo($file->getFilename(), \PATHINFO_FILENAME) . '.html.twig';

                if (!\is_dir($blockDirectory)) {
                    $output->writeln('<error>Le dossier "' . $blockDirectory . '" n\'existe pas</error>');
                } else {
                    // On vérifie si le fichier TWIG qui comporte le même nom que l'image existe
                    if ($finder->files()->in($blockDirectory)->name($twigFile)->count() > 0) {
                        $fileName = $file->getBasename();
                        $title = $file->getFilename();

                        $mediaFileVersionMeta = $manager->getRepository(FileVersionMeta::class)->findOneBy(
                            ['title' => $fileName]
                        );
                        $media = $mediaFileVersionMeta ? $mediaFileVersionMeta->getFileVersion()->getFile()->getMedia(
                        ) : null;

                        $associatedBlock = $media ? $manager->getRepository(
                            WebsiteSettingsBlocksStyles::class
                        )->findOneBy(
                            ['image' => $media]
                        ) : null;

                        // Si le MEDIA existe mais que le block n'est plus en BDD, on le supprime
                        if ($media && !$associatedBlock) {
                            $this->deleteMedia($media);
                            $output->writeln(sprintf('Le media du bloc %s a été supprimé', $title));
                        }

                        // Si le MEDIA existe et que le bloc est en BDD, on met à jour le MEDIA
                        if ($media && $associatedBlock) {
                            $this->deleteMedia($media);

                            $newMedia = $this->createMedia(
                                $manager,
                                $user,
                                $collection,
                                $file,
                                $fileName,
                                $title,
                                $locales,
                            );

                            if ($newMedia) {
                                $associatedBlock->setImage($newMedia);
                                $manager->persist($associatedBlock);
                                $updatedBlocks[] = $twigFile;
                            } else {
                                $output->writeln(
                                    '<error>UPDATE : Le media "' . $twigFile . '" n\'a pas pu être créé</error>',
                                );
                            }
                        }

                        // Si le bloc n'existe pas, on le créé
                        if (!$associatedBlock) {
                            $newMedia = $this->createMedia(
                                $manager,
                                $user,
                                $collection,
                                $file,
                                $fileName,
                                $title,
                                $locales,
                            );

                            if ($newMedia) {
                                $block = new WebsiteSettingsBlocksStyles();
                                $block->setCreator($user);
                                $block->setChanger($user);
                                $block->setTwigFile(\str_replace('.html.twig', '', $twigFile));
                                $block->setImage($newMedia);
                                $block->setBlockType($blockName);
                                $block->setAnimation('none');
                                $block->setActive(true);

                                $manager->persist($block);

                                $addedBlocks[] = $twigFile;
                            } else {
                                $output->writeln(
                                    '<error>CREATE : Le media "' . $twigFile . '" n\'a pas pu être créé</error>',
                                );
                            }
                        }
                    } else {
                        $output->writeln(
                            '<error>Le fichier TWIG "' . $twigFile . '" n\'existe pas pour l\'image "' . $file->getBasename(
                            ) . '"</error>',
                        );
                    }
                }
            }
        }

        $manager->flush();

        $output->writeln('');

        empty($addedBlocks) ? $output->writeln('<comment>Aucun bloc ajouté</comment>') : $output->writeln(
            '<comment>Les blocs suivants ont été ajoutés :</comment>'
        );

        foreach ($addedBlocks as $block) {
            $output->writeln($block);
        }

        $output->writeln('');

        empty($updatedBlocks) ? $output->writeln('<comment>Aucun bloc mis à jour</comment>') : $output->writeln(
            '<comment>Les blocs suivants ont été mis à jour :</comment>'
        );

        foreach ($updatedBlocks as $block) {
            $output->writeln($block);
        }
    }

    private function createMedia(
        ObjectManager $manager,
        User $user,
        $collection,
        $fileInfo,
        $fileName,
        $title,
        $locales,
    ): ?Media {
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

        if ($uploadedFile) {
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

            foreach ($locales as $locale) {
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

        return null;
    }

    private function deleteMedia(Media $media): void
    {
        $defaultFileVersionMeta = $this->getDefaultFileVersionMeta($media);
        $mediaTitle = $defaultFileVersionMeta ? $defaultFileVersionMeta->getTitle() : null;
        $locale = $defaultFileVersionMeta ? $defaultFileVersionMeta->getLocale() : null;
        $collectionId = $media->getCollection()->getId();

        foreach ($media->getFiles() as $file) {
            /** @var FileVersion $fileVersion */
            foreach ($file->getFileVersions() as $fileVersion) {
                $this->formatManager->purge(
                    $media->getId(),
                    $fileVersion->getName(),
                    $fileVersion->getMimeType()
                );

                $this->storage->remove($fileVersion->getStorageOptions());

                foreach ($fileVersion->getMeta() as $fileVersionMeta) {
                    // this will trigger massive-search deindex
                    $this->em->remove($fileVersionMeta);
                }
                foreach ($fileVersion->getFormatOptions() as $formatOptions) {
                    $this->em->detach($formatOptions);
                }
                $this->em->detach($fileVersion);
            }
            $this->em->detach($file);
        }


        $this->em->remove($media);

        $this->domainEventCollector->collect(
            new MediaRemovedEvent($media->getId(), $collectionId, $mediaTitle, $locale)
        );

        $this->em->flush();
    }

    private function getDefaultFileVersionMeta(MediaInterface $media): ?FileVersionMeta
    {
        $file = $media->getFiles()[0] ?? null;
        $fileVersion = $file ? $file->getLatestFileVersion() : null;

        return $fileVersion ? $fileVersion->getDefaultMeta() : null;
    }

    private function purgeBlocksAndMedias(ObjectManager $manager): void
    {
        $output = new ConsoleOutput();
        $output->writeln('Purge des blocs et des médias...');

        $blocks = $manager->getRepository(WebsiteSettingsBlocksStyles::class)->findAll();
        foreach ($blocks as $block) {
            // TODO: Vérification des dépendances

            $manager->remove($block->getImage());
            $manager->remove($block);
        }

        $manager->flush();

        $output->writeln('Les blocs et les médias ont été purgés');
    }
}
