import React from 'react';
import ImageCard from './ImageCard';
import imageCardListStyles from './imageCardList.scss';
import PropTypes from 'prop-types';

class ImageCardList extends React.PureComponent {
    static propTypes = {
        children: PropTypes.arrayOf(PropTypes.element.isRequired),
        onImageCardClick: PropTypes.func,
    };

    static ImageCard = ImageCard;

    cloneImageCards(originalImageCards) {
        return React.Children.map(originalImageCards, (imageCard) => (
            React.createElement('li', {},
                React.cloneElement(
                    imageCard,
                    {
                        ...imageCard.props,
                        onClick: this.handleImageCardClick,
                    }
                )
            )
        ));
    }

    handleImageCardClick = (imageCardId) => {
        if (this.props.onImageCardClick) {
            this.props.onImageCardClick(imageCardId);
        }
    };

    render() {
        const { children } = this.props;
        const clonedImageCards = this.cloneImageCards(children);

        return (
            React.createElement('ul', { className: imageCardListStyles.imageCardList }, clonedImageCards)
        );
    }
}

export default ImageCardList;
