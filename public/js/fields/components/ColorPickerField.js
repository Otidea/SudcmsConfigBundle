import {observer} from 'mobx-react';
import React, {Component} from 'react';
import {RadioGroup, Radio} from 'sulu-admin-bundle/components/Radio';
import Select from 'sulu-admin-bundle/components/Select'
import './ColorPickerField.scss';
import CustomOption from "./CustomOption";

const getBackgroundStyle = (colors) => {
	const colorCount = colors.length;

	console.log(colors);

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
				radioArray[i][j].children[0].style = getBackgroundStyle(this.colorlist[j]["value"]);
			}
		}
	}

	render() {
		const {colors} = this.state;
		const {value, getColorValue} = this.props;
		const colorlist = [];
		this.colorlist = [];
		let currentColor = null;

		if (colors && colors.length <= 6) {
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
		} else if (colors && colors.length > 6) {
			colors.forEach((item, index) => {
				const colorValue = getColorValue(item);
				if (value === item.id) {
					currentColor = colorValue;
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
				{colors && colors.length <= 6 ? (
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
