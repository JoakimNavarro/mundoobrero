wp.blocks.registerBlockType('mundoobrero/autor-asterisco', {
    edit: () => wp.element.createElement('p', null, 'Asterisco de autor/a'),
    save: () => null // Bloque renderizado en PHP
});
