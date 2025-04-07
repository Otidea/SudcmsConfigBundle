import React from 'react';
import classNames from 'classnames';
import Icon from 'sulu-admin-bundle/components/Icon'; // Assure-toi d'avoir accès à Icon, sinon crée un simple `<span>`
import Checkbox from 'sulu-admin-bundle/components/Checkbox'; // Idem pour Checkbox
import optionStyles from './options.scss';

const ANCHOR_WIDTH_DIFFERENCE = 10;

class CustomOption extends React.PureComponent {
	static defaultProps = {
		anchorWidth: 0,
		disabled: false,
		selected: false,
		selectedVisualization: 'icon',
		color: 'transparent'
	};

	triggerButton = () => {
		if (this.props.onClick) {
			this.props.onClick(this.props.value);
		}
	};

	handleButtonClick = () => {
		this.triggerButton();
	};

	handleButtonKeyDown = (event) => {
		if (event.key === 'Enter') {
			event.preventDefault();
			event.stopPropagation();
			this.triggerButton();
		}
	};

	setItemRef = (ref) => {
		const {optionRef, selected} = this.props;
		if (optionRef && ref) {
			optionRef(ref, selected);
		}
	};

	setButtonRef = (ref) => {
		const {buttonRef} = this.props;
		if (buttonRef) {
			buttonRef(ref);
		}
	};

	renderSelectedVisualization() {
		if (this.props.selectedVisualization === 'icon') {
			return this.props.selected ? <Icon className={optionStyles.icon} name="su-check"/> : null;
		}
		return (
			<Checkbox
				checked={this.props.selected}
				className={optionStyles.input}
				onChange={this.handleButtonClick}
				tabIndex={-1}
			/>
		);
	}

	handleMouseMove = () => {
		if (this.props.requestFocus) {
			this.props.requestFocus();
		}
	};

	render() {
		const {
			anchorWidth,
			selected,
			children,
			disabled,
			selectedVisualization,
			color,
			text
		} = this.props;

		const optionClass = classNames(
			optionStyles.option,
			optionStyles[selectedVisualization],
			{
				[optionStyles.selected]: selected,
			}
		);

		const spanClass = classNames(
			optionStyles.colorRectangle
		);

		return (
			<li onMouseMove={this.handleMouseMove} ref={this.setItemRef}>
				<button
					className={optionClass}
					disabled={disabled}
					onClick={this.handleButtonClick}
					onKeyDown={this.handleButtonKeyDown}
					ref={this.setButtonRef}
					style={{minWidth: anchorWidth + ANCHOR_WIDTH_DIFFERENCE}}
					type="button"
				>
					{this.renderSelectedVisualization()}
					<span style={this.props.getBackgroundStyle(color)} className={spanClass}>{text}</span>
					{children}
				</button>
			</li>
		);
	}
}

export default CustomOption;
