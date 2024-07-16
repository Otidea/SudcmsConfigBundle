import {observer} from 'mobx-react';
import React from 'react';
import ImageCardList from './components/ImageCardList';
import Pagination from 'sulu-admin-bundle/components/Pagination';
import FlatStructureStrategy from 'sulu-admin-bundle/containers/List/structureStrategies/FlatStructureStrategy';
import DefaultLoadingStrategy from 'sulu-admin-bundle/containers/List/loadingStrategies/DefaultLoadingStrategy';
import AbstractAdapter from 'sulu-admin-bundle/containers/List/adapters/AbstractAdapter';

const THUMBNAIL_SIZE = 'sulu-260x';

@observer
class ImageCardAdapter extends AbstractAdapter {
    static LoadingStrategy = DefaultLoadingStrategy;

    static StructureStrategy = FlatStructureStrategy;

    static icon = 'su-folder';

    static defaultProps = {
        data: [],
    };

    render() {
        const {
            data,
            limit,
            loading,
            onItemClick,
            onItemSelectionChange,
            onLimitChange,
            onPageChange,
            page,
            paginated,
            pageCount,
            selections,
        } = this.props;

        const imageCardList = (
            <ImageCardList onFolderClick={onItemClick}>
                {data.map((item: Object) => {
                    const selected = selections.includes(item.id);
                    return (
                        <ImageCardList.ImageCard
                            id={item.id}
                            image={item.image[THUMBNAIL_SIZE]}
                            key={item.id}
                            title={item.twigFile}
                            onClick={onItemClick}
                            onSelectionChange={onItemSelectionChange}
                            selected={selected}
                        />
                    )}
                )}
            </ImageCardList>
        );

        if (!paginated || (page === 1 && data.length === 0)) {
            return imageCardList;
        }

        if (pageCount === undefined) {
            return imageCardList;
        }

        return (
            <Pagination
                currentLimit={limit}
                currentPage={page}
                loading={loading}
                onLimitChange={onLimitChange}
                onPageChange={onPageChange}
                totalPages={pageCount}
            >
                {imageCardList}
            </Pagination>
        );
    }
}

export default ImageCardAdapter;
