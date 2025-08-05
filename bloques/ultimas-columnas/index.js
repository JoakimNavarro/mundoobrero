wp.blocks.registerBlockType('mundoobrero/ultimas-columnas', {
    edit: () => wp.element.createElement('p', null, 'Vista previa de Últimas Columnas'),
    save: () => null // Bloque renderizado en PHP
});
