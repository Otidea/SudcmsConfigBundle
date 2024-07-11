// @flow
import React from 'react';
import imageCardStyles from './imageCard.scss';

type Props = {|
    hasPermissions: boolean,
    id: string | number,
    image: ?string,
    onClick?: (id: string | number, selected: boolean) => void,
    onSelectionChange?: ?(id: string | number, selected: boolean) => void,
    selected: boolean,
    title: string,
|};

export default class ImageCard extends React.PureComponent<Props> {
    static defaultProps = {
        selected: false,
    };

    handleClick = () => {
        const {
            id,
            onClick,
            selected,
            onSelectionChange,
        } = this.props;

        if (onClick && onSelectionChange) {
            onSelectionChange(id, !selected);
        }
    };

    handleKeypress = (event: SyntheticKeyboardEvent<HTMLElement>) => {
        const {
            id,
            onClick,
            selected,
            onSelectionChange,
        } = this.props;

        if (!onClick || !onSelectionChange) {
            return;
        }

        if (event.key === 'Enter' || event.key === ' ') {
            event.stopPropagation();
            onSelectionChange(id, !selected);
        }
    };

    render() {
        const {
            id,
            title,
            image,
            selected,
        } = this.props;

        return (
            <div
                className={`${imageCardStyles.imageCard} ${selected ? imageCardStyles.selected : ''}`}
                onClick={this.handleClick}
                onKeyPress={this.handleKeypress}
                role="button"
                tabIndex="0"
            >
                {selected
                    ? <img src={image} alt={title}/>
                    : <img src={image} alt={title}/>
                }
            </div>
        );
    }
}
