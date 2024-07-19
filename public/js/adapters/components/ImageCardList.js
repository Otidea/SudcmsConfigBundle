// @flow
import React from 'react';
import ImageCard from './ImageCard';
import imageCardListStyles from './imageCardList.scss';
import type {ChildrenArray, Element} from 'react';

type Props = {
    children: ChildrenArray<Element<typeof ImageCard>>,
    onImageCardClick?: ?(imageCardId: string | number) => void,
};

export default class ImageCardList extends React.PureComponent<Props> {
    static ImageCard = ImageCard;

    cloneImageCards(originalImageCards: ChildrenArray<Element<typeof ImageCard>>) {
        return React.Children.map(originalImageCards, (imageCard) => (
            <li>
                {
                    React.cloneElement(
                        imageCard,
                        {
                            ...imageCard.props,
                            onClick: this.handleImageCardClick,
                        }
                    )
                }
            </li>
        ));
    }

    handleImageCardClick = (imageCardId: string | number) => {
        if (this.props.onImageCardClick) {
            this.props.onImageCardClick(imageCardId);
        }
    };

    render() {
        const {children} = this.props;
        const clonedImageCards = this.cloneImageCards(children);

        return (
            <ul className={imageCardListStyles.imageCardList}>
                {clonedImageCards}
            </ul>
        );
    }
}
