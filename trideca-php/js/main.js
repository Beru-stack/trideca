// Trideca — a little check on the sale form, and nothing else.
console.log("Trideca loaded");

const quantity = document.querySelector('#quantity');
const quantityMessage = document.querySelector('#quantity-message');

function checkQuantity() {
    const amount = Number(quantity.value);
    if (quantity.value === "") {
        quantityMessage.textContent = "";
    } else if (amount <= 0) {
        quantityMessage.textContent = "Quantity must be more than 0";
    } else {
        quantityMessage.textContent = "";
    }
}
if (quantity) {
    quantity.addEventListener('input', checkQuantity);
}
