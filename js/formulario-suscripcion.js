jQuery(document).ready(function($) {

function setJetpackSelectValue($select, valor) {
    // Primero asegurar que el elemento existe
    if ($select.length === 0) return;
    
    // Cambiar el valor
    $select.val(valor);
    
    // Disparar eventos normales
    $select.trigger('input').trigger('change');
    
    // Disparar eventos nativos
    const nativeInput = new Event('input', { bubbles: true });
    const nativeChange = new Event('change', { bubbles: true });
    $select[0].dispatchEvent(nativeInput);
    $select[0].dispatchEvent(nativeChange);
    
    // Solución definitiva: Esperar a que Jetpack esté listo
    setTimeout(() => {
        $select.val(valor);
        $select[0].dispatchEvent(new Event('change', { bubbles: true }));
        
        // Actualizar el contexto de WordPress
        if (wp && wp.interactivity) {
            const context = wp.interactivity.getContext($select[0]);
            if (context) {
                context.state.fieldValue = valor;
            }
        }
    }, 300);
}
	
function setJetpackInputValue($container, element, value, visibility = null) {
    // 1. Obtener el elemento objetivo (input o label)
    const $target = element === 'input' 
        ? $container.find('input').first() 
        : $container.find('label').first();

    if (!$target.length) {
        console.error(`No se encontró ${element} en el contenedor.`);
        return;
    }

    // 2. Si es un input, actualizar valor y eventos
    if (element === 'input') {
        $target.val(value);
        
        // Disparar eventos nativos para Jetpack
        const nativeInputEvent = new Event('input', { bubbles: true });
        $target[0].dispatchEvent(nativeInputEvent);
        $target.trigger('change');
    } 
    // 3. Si es un label, actualizar texto Y el data-wp-context
    else if (element === 'label') {
        $target.text(value); // Cambiar texto visualmente

        // Actualizar fieldLabel en data-wp-context
        const contextData = JSON.parse($container.attr('data-wp-context'));
        contextData.fieldLabel = value; // Modificamos el fieldLabel
        $container.attr('data-wp-context', JSON.stringify(contextData)); // Guardamos cambios
    }

    // 4. Controlar visibilidad (opcional)
    if (visibility === 'hide') $container.fadeOut('slow');
    if (visibility === 'show') $container.fadeIn('slow');
}
	
    const $tipoPersona = $('#g34303-tipodesuscripcin');
	const $nombre = $('.form-nombre-wrap');
	const $apellido1 = $('.form-apellido-1-wrap');
    const $apellido2 = $('.form-apellido-2-wrap');
    const $tipoPago = $('#g34303-formadepago');
    const $iban = $('.form-iban-wrap');
	const $transferencia = $('.form-transferencia');
	const $periodo = $('#g34303-periododesuscripcin');
	
$(window).on('load', function() {
    setJetpackSelectValue($tipoPersona, 'Persona física');
	setJetpackSelectValue($tipoPago, 'Domiciliación bancaria');
	setJetpackSelectValue($periodo, '1 año');
});
	
    $tipoPersona.on('change', function() {
        if ($tipoPersona.val() === 'Persona física') {
            setJetpackInputValue($nombre, 'label', 'Nombre');
			setJetpackInputValue($apellido1, 'label', 'Apellido 1');
			setJetpackInputValue($apellido2, 'input', '','show');
        } else {
            setJetpackInputValue($nombre, 'label', 'Nombre Grupo Institucional');
			setJetpackInputValue($apellido1, 'label', 'Ambito Grupo Institucional');
			setJetpackInputValue($apellido2, 'input', 'No aplica: Grupo Institucional','hide');
        }
    });
		
	$tipoPago.on('change', function() {
        if ($tipoPago.val() === 'Domiciliación bancaria') {
            setJetpackInputValue($iban, 'input', '', 'show');
			$transferencia.fadeOut('slow')
        } else {
            setJetpackInputValue($iban, 'input', 'No aplica: ingreso/transferencia.', 'hide');
			$transferencia.fadeIn('slow')
        } 
    });		
});
