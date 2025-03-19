import {observer} from 'mobx-react';
import React, {Component} from 'react';
import classNames from 'classnames';
import {RadioGroup, Radio} from 'sulu-admin-bundle/components/Radio';
import Select from 'sulu-admin-bundle/components/Select'
import {translate} from 'sulu-admin-bundle/utils';
import './ColorPickerField.scss';
import CustomOption from "./CustomOption";
import optionStyles from './options.scss';

const getBackgroundStyle = (colors) => {
	const colorCount = colors.length;

	if (colorCount === 1) {
		return `background: ${colors[0]}`;
	}

	if (colorCount === 2) {
		return `background: linear-gradient(to right, ${colors[0]} 0%, ${colors[0]} 50%, ${colors[1]} 50%, ${colors[1]} 100%)`;
	}

	if (colorCount === 3) {
		return `
            background: linear-gradient(to right, ${colors[0]} 0%, ${colors[0]} 33%, ${colors[1]} 33%, ${colors[1]} 66%, ${colors[2]} 66%, ${colors[2]} 100%)
        `;
	}

	if (colorCount === 4) {
		return `
            background: linear-gradient(to right, ${colors[0]} 0%, ${colors[0]} 50%, ${colors[1]} 50%, ${colors[1]} 100%),
            linear-gradient(to right, ${colors[2]} 0%, ${colors[2]} 50%, ${colors[3]} 50%, ${colors[3]} 100%);
            background-size: 100% 50%;
            background-position: center top, center bottom;
            background-repeat: no-repeat;
        `;
	}

	return {};
};

@observer
class ColorPickerField extends Component {
	constructor(props) {
		super(props);
		this.handleChange = this.handleChange.bind(this);
		this.colorlist = [];
		this.state = {
			colors: null,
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
		if (this.state.colors !== prevState.colors) {
			this.changeColor();
		}
	}

	changeColor() {
		const radiogroup = document.getElementsByClassName(this.props.type + "-radiogroup-element");
		const radioArray = [];

		for (let i = 0; i < radiogroup.length; i++) {
			let label = radiogroup[i].children;
			radioArray.push(label);
			radiogroup[i].parentElement.parentElement.parentElement.classList.add("radio-container");
			for (let j = 0; j < radioArray[i].length; j++) {
				if (this.colorlist[j] !== undefined) {
					radioArray[i][j].children[0].style = getBackgroundStyle(this.colorlist[j]["value"]);
				} else {
					// Attribuer le style CSS de la croix rouge
					radioArray[i][j].children[0].style = `
						background: white;
						background-image:
							linear-gradient(45deg, transparent 47%, red 47%, red 53%, transparent 53%),
							linear-gradient(-45deg, transparent 47%, red 47%, red 53%, transparent 53%);
						background-size: 100% 100%;
						background-position: center;
						background-repeat: no-repeat;
					`;
				}
			}
		}
	}

	render() {
		const {colors} = this.state;
		const {value, getColorValue, minOccurs} = this.props;
		const colorlist = [];
		this.colorlist = [];
		let currentColor = null;

		if (value === null || value === undefined) {
			this.handleChange("none");
		}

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
						value={"none"}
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
						selected={value === "none"}
						selectedVisualization="icon"
						onClick={this.handleChange}
						color={""}
						text={translate('sulu_admin.none_selected')}
					>
					</CustomOption>
				);
			}

			colors.forEach((item, index) => {
				const colorValue = getColorValue(item);
				if (value === item.id) {
					// currentColor = colorValue;
					currentColor = <span style={{backgroundColor: colorValue}} className={spanClass}></span>;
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
					>
					</CustomOption>
				);
			})
		}

		return (
			<>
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
			</>
		);
	}
}

export default ColorPickerField;
