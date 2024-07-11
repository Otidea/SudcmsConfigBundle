import React from 'react';
import ColorPickerField from './components/ColorPickerField';
import { ResourceRequester } from 'sulu-admin-bundle/services';

class WebsiteSettingsBlocksColorsPicker extends React.Component {
    fetchColors() {
        return ResourceRequester.get('website_settings_blocks_colors', {
            limit: 300,
            isActive: true
        }).then(data => data._embedded.website_settings_blocks_colors);
    }

    getColorValue(item) {
        return [item.backgroundColor, item.titleColor, item.subTitleColor, item.paragraphColor];
    }

    render() {
        return (
            <ColorPickerField
                {...this.props}
                fetchColors={this.fetchColors}
                getColorValue={this.getColorValue}
            />
        );
    }
}

export default WebsiteSettingsBlocksColorsPicker;
