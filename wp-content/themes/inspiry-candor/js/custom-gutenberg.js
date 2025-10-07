wp.hooks.addFilter(
    'blocks.registerBlockType',
    'custom/paragraph-placeholder',
    function(settings, name) {
        if (name === 'core/paragraph') {
            settings.attributes = {
                ...settings.attributes,
                placeholder: {
                    type: 'string',
                    default: 'Add Description'
                }
            };
        }
        return settings;
    }
);
