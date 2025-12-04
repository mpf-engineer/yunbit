// Función que valida el formulario
function validarFormulario() 
{
    let form = document.getElementById('formCliente');

    let name = form.name.value.trim();
    let address = form.address.value.trim();
    let telf = form.telf.value.trim();
    let description = form.description.value.trim();
    let type = form.type.value.trim().toUpperCase();

    // Validamos que ningún campo esté vacío
    if (name === "" || address === "" || telf === "" || description === "" || type === "") 
    {
        alert("Por favor completa todos los campos");
        return false;
    }

    // Validamos que el teléfono sea numérico
    if (isNaN(telf)) 
    {
        alert("El teléfono debe ser numérico");
        return false;
    }

    // Validamos que el tipo sea P ó N
    if (type !== "P" && type !== "N") 
    {
        alert("El tipo debe ser P (Premium) o N (Normal)");
        return false;
    }

    return true;
}

// Asociamos la validación al submit
let form = document.getElementById('formCliente');
form.onsubmit = function() {
    return validarFormulario(); // Si devuelve false, no se envía
};
