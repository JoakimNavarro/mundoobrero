wp.blocks.registerBlockType('mundoobrero/redes-de-autores', {
    edit: () => wp.element.createElement('p', null, 'Vista previa de Redes de Autores'),
    save: () => null // Bloque renderizado en PHP
});
