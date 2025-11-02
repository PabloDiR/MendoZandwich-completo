document.addEventListener("DOMContentLoaded", function () {

    const fmt = val =>
        new Intl.NumberFormat("es-AR", {
            style: "currency",
            currency: "ARS",
            maximumFractionDigits: 0,
        }).format(val);

    const productoEl = document.getElementById("producto");
    const cantidadEl = document.getElementById("cantidad");
    const extrasEls = Array.from(document.querySelectorAll(".extra"));
    const ivaCheck = document.getElementById("incluirIva");
    const subtotalEl = document.getElementById("subtotal");
    const ivaMontoEl = document.getElementById("ivaMonto");
    const totalEl = document.getElementById("total");
    const inputTotal = document.getElementById("inputTotal");

    function calcular() {
        const precioBase = parseFloat(productoEl.selectedOptions[0].dataset.precio) || 0;
        const cantidad = Math.max(1, parseInt(cantidadEl.value) || 1);
        const extrasSuma = extrasEls.reduce(
            (s, el) => s + (el.checked ? parseFloat(el.dataset.price || 0) : 0),
            0
        );

        const subtotal = (precioBase + extrasSuma) * cantidad;
        const iva = ivaCheck.checked ? subtotal * 0.21 : 0;
        const total = subtotal + iva;

        subtotalEl.textContent = fmt(subtotal);
        ivaMontoEl.textContent = fmt(iva);
        totalEl.textContent = fmt(total);

        inputTotal.value = total.toFixed(2);
    }

    [productoEl, cantidadEl, ivaCheck, ...extrasEls].forEach((el) => {
        el.addEventListener("change", calcular);
        el.addEventListener("input", calcular);
    });

    calcular();
});
