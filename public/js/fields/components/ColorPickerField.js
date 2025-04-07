import {observer} from 'mobx-react';
import React, {Component} from 'react';
import classNames from 'classnames';
import {RadioGroup, Radio} from 'sulu-admin-bundle/components/Radio';
import Select from 'sulu-admin-bundle/components/Select'
import {translate} from 'sulu-admin-bundle/utils';
import './ColorPickerField.scss';
import CustomOption from "./CustomOption";
import optionStyles from './options.scss';

// const getBackgroundStyle = (colors) => {
// 	const colorCount = colors.length;
//
// 	if (colorCount === 1) {
// 		return `background: ${colors[0]}`;
// 	}
//
// 	if (colorCount === 2) {
// 		return `background: linear-gradient(to right, ${colors[0]} 0%, ${colors[0]} 50%, ${colors[1]} 50%, ${colors[1]} 100%)`;
// 	}
//
// 	if (colorCount === 3) {
// 		return `
//             background: linear-gradient(to right, ${colors[0]} 0%, ${colors[0]} 33%, ${colors[1]} 33%, ${colors[1]} 66%, ${colors[2]} 66%, ${colors[2]} 100%)
//         `;
// 	}
//
// 	if (colorCount === 4) {
// 		return `
//             background: linear-gradient(to right, ${colors[0]} 0%, ${colors[0]} 50%, ${colors[1]} 50%, ${colors[1]} 100%),
//             linear-gradient(to right, ${colors[2]} 0%, ${colors[2]} 50%, ${colors[3]} 50%, ${colors[3]} 100%);
//             background-size: 100% 50%;
//             background-position: center top, center bottom;
//             background-repeat: no-repeat;
//         `;
// 	}
//
// 	return {};
// };

const getBackgroundStyle = (colors) => {
	const colorCount = colors.length;

	if (colorCount === 1) {
		return {backgroundColor: colors[0]};
	}

	if (colorCount === 2) {
		return {
			background: `linear-gradient(to right, ${colors[0]} 0%, ${colors[0]} 50%, ${colors[1]} 50%, ${colors[1]} 100%)`
		};
	}

	if (colorCount === 3) {
		return {
			background: `linear-gradient(to right, ${colors[0]} 0%, ${colors[0]} 33%, ${colors[1]} 33%, ${colors[1]} 66%, ${colors[2]} 66%, ${colors[2]} 100%)`
		};
	}

	if (colorCount === 4) {
		return {
			background: `
                linear-gradient(to right, ${colors[0]} 0%, ${colors[0]} 50%, ${colors[1]} 50%, ${colors[1]} 100%) center top / 100% 50% no-repeat,
                linear-gradient(to right, ${colors[2]} 0%, ${colors[2]} 50%, ${colors[3]} 50%, ${colors[3]} 100%) center bottom
            `,
		};
	}

	return {};
};

@observer
class ColorPickerField extends Component {
	constructor(props) {
		super(props);
		this.handleChange = this.handleChange.bind(this);
		this.colorlist = [];
		this.containerRef = React.createRef();
		this.state = {
			colors: null,
			hasInitializedValue: false,
		};
	}

	handleChange(value) {
		this.props.onChange(value);
		this.props.onFinish();
	}

	componentDidMount() {
		this.props.fetchColors()
			.then((data) => {
				this.setState({colors: data});
			})
			.catch((error) => {
				console.error('Error fetching data:', error);
			});
	}

	componentDidUpdate(prevProps, prevState) {
		if (!this.state.hasInitializedValue && this.props.value === undefined) {
			this.handleChange(null);
			this.setState({hasInitializedValue: true});
		}

		if (this.state.colors !== prevState.colors) {
			this.changeColor();
		}
	}

	changeColor() {
		const radiogroups = this.containerRef.current?.getElementsByClassName(`${this.props.type}-radiogroup-element`);

		Array.from(radiogroups).forEach((group) => {
			const labels = group.children;

			group.parentElement.parentElement.parentElement.classList.add("radio-container");

			Array.from(labels).forEach((label, labelIndex) => {
				const radioBox = label.children[0];
				const color = this.colorlist[labelIndex]?.value;

				if (color) {
					this._applyColorStyle(radioBox, color);
				} else {
					this._applyCrossStyle(radioBox);
				}
			});
		});
	}

	_applyColorStyle(element, color) {
		const styleObject = getBackgroundStyle(color);
		Object.keys(styleObject).forEach((key) => {
			element.style[key] = styleObject[key];
		});
	}

	_applyCrossStyle(element) {
		element.style = `
			background: white;
			background-image:
				linear-gradient(45deg, transparent 47%, red 47%, red 53%, transparent 53%),
				linear-gradient(-45deg, transparent 47%, red 47%, red 53%, transparent 53%);
			background-size: 100% 100%;
			background-position: center;
			background-repeat: no-repeat;
		`;
	}

	render() {
		const {colors} = this.state;
		const {value, getColorValue, minOccurs} = this.props;
		const colorlist = [];
		this.colorlist = [];
		let currentColor = null;

		const spanClass = classNames(
			optionStyles.colorRectangleSelected
		);

		if (colors && colors.length <= 5) {
			colors.forEach((item, index) => {
				const colorValue = getColorValue(item);
				if (value === item.id) {
					currentColor = colorValue;
				}
				this.colorlist.push({index: item.id, value: colorValue});
				colorlist.push(
					<Radio
						value={item.id}
						key={index}
					/>
				);
			});

			if (minOccurs === 0 || minOccurs === null) {
				colorlist.push(
					<Radio
						value={null}
						key={colors.length}
					/>
				);
			}
		} else if (colors && colors.length > 5) {
			if (minOccurs === 0 || minOccurs === null) {
				if (value === null || value === undefined || value === "none") {
					currentColor = translate('sulu_admin.none_selected');
				}
				// Add Custom Option with NULL value
				colorlist.push(
					<CustomOption
						key={"null"}
						value={null}
						anchorWidth={0}
						disabled={false}
						selected={value === null}
						selectedVisualization="icon"
						onClick={this.handleChange}
						color={""}
						text={translate('sulu_admin.none_selected')}
						getBackgroundStyle={getBackgroundStyle}
					>
					</CustomOption>
				);
			}

			colors.forEach((item, index) => {
				const colorValue = getColorValue(item);
				console.log(colorValue)
				if (value === item.id) {
					// currentColor = <span style={{backgroundColor: colorValue}} className={spanClass}></span>
					currentColor = <span style={getBackgroundStyle(colorValue)} className={spanClass}></span>;
				}
				this.colorlist.push({index: item.id, value: colorValue});
				colorlist.push(
					<CustomOption
						key={item.id}
						value={item.id}
						anchorWidth={0}
						disabled={false}
						selected={value === item.id}
						selectedVisualization="icon"
						onClick={this.handleChange}
						color={colorValue}
						getBackgroundStyle={getBackgroundStyle}
					>
					</CustomOption>
				);
			})
		}

		console.log(this.colorlist)

		return (
			<div ref={this.containerRef}>
				{colors && colors.length <= 5 ? (
					<RadioGroup
						value={value}
						onChange={this.handleChange}
						className={this.props.type + "-radiogroup-element color-picker-radiogroup"}
					>
						{colorlist}
					</RadioGroup>
				) : colors ? (
					<Select
						closeOnSelect={true}
						displayValue={currentColor}
						isOptionSelected={this.handleChange}
						onSelect={this.handleChange}
						skin="default"
					>{colorlist}</Select>
				) : (<div>Loading...</div>)}
			</div>
		);
	}
}

export default ColorPickerField;
