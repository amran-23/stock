function validateForm() {
    let price = document.forms["form"]["price"].value;

    if (price == "" || isNaN(price)) {
        alert("Enter valid price");
        return false;
    }
}