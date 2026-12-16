/**
 * Formulario de pedidos (RF1).
 * Calcula el precio en pantalla al cambiar producto, tamaño, base, toppings o cantidad.
 * El cálculo que cuenta es el del servidor (PedidoService); este solo es una ayuda visual.
 */
const formatoColones = new Intl.NumberFormat('es-CR', {
    style: 'currency',
    currency: 'CRC',
    maximumFractionDigits: 0,
});

const numero = (valor) => Number.parseFloat(valor ?? '0') || 0;

const precioDeOpcion = (select, atributo) => {
    const opcion = select?.selectedOptions?.[0];
    return opcion ? numero(opcion.dataset[atributo]) : 0;
};

function calcularLinea(linea) {
    const producto = precioDeOpcion(linea.querySelector('[data-campo="producto"]'), 'precio');
    const tamano = precioDeOpcion(linea.querySelector('[data-campo="tamano"]'), 'recargo');
    const base = precioDeOpcion(linea.querySelector('[data-campo="base"]'), 'recargo');
    const toppings = [...linea.querySelectorAll('[data-campo="topping"]:checked')]
        .reduce((suma, casilla) => suma + numero(casilla.dataset.precio), 0);
    const cantidad = Math.max(1, Math.floor(numero(linea.querySelector('[data-campo="cantidad"]')?.value)) || 1);

    const unitario = producto + tamano + base + toppings;
    return { unitario, subtotal: unitario * cantidad };
}

export function iniciarFormularioPedido() {
    const formulario = document.querySelector('[data-pedido-form]');
    if (!formulario) return;

    const contenedor = formulario.querySelector('[data-lineas]');
    const plantilla = formulario.querySelector('template[data-plantilla-linea]');
    const totalEl = formulario.querySelector('[data-total]');
    let siguiente = Number.parseInt(formulario.dataset.siguienteIndice ?? '0', 10);

    const actualizar = () => {
        let total = 0;
        contenedor.querySelectorAll('[data-linea]').forEach((linea) => {
            const { unitario, subtotal } = calcularLinea(linea);
            linea.querySelector('[data-precio-unitario]').textContent = formatoColones.format(unitario);
            linea.querySelector('[data-subtotal]').textContent = formatoColones.format(subtotal);
            total += subtotal;
        });
        totalEl.textContent = formatoColones.format(total);

        const lineas = contenedor.querySelectorAll('[data-linea]');
        lineas.forEach((linea) => {
            const quitar = linea.querySelector('[data-quitar]');
            if (quitar) quitar.hidden = lineas.length === 1;
        });
    };

    formulario.addEventListener('input', actualizar);
    formulario.addEventListener('change', actualizar);

    formulario.addEventListener('click', (evento) => {
        const agregar = evento.target.closest('[data-agregar-linea]');
        if (agregar) {
            const html = plantilla.innerHTML.replaceAll('__i__', String(siguiente));
            siguiente += 1;
            contenedor.insertAdjacentHTML('beforeend', html);
            actualizar();
            contenedor.lastElementChild.querySelector('select')?.focus();
            return;
        }

        const quitar = evento.target.closest('[data-quitar]');
        if (quitar && contenedor.querySelectorAll('[data-linea]').length > 1) {
            quitar.closest('[data-linea]').remove();
            actualizar();
        }
    });

    actualizar();
}
