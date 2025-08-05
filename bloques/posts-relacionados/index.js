wp.blocks.registerBlockType('mundoobrero/posts-relacionados', {
    edit: () => wp.element.createElement('p', null, 'Bloque de Posts Relacionados'),
    save: () => null // Bloque renderizado en PHP
});
