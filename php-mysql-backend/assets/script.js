
function validateForm() {
    let ime = document.forms["userForm"]["ime"].value;
    let prezime = document.forms["userForm"]["prezime"].value;
    let email = document.forms["userForm"]["email"].value;

    if (ime.length < 2) {
        alert("Ime mora imati najmanje 2 slova!");
        return false;
    }

    if (prezime.length < 2) {
        alert("Prezime mora imati najmanje 2 slova!");
        return false;
    }

    if (!email.includes("@")) {
        alert("Email nije ispravan!");
        return false;
    }

    return true;
}

function confirmDelete() {
    return confirm("Da li ste sigurni da želite obrisati korisnika?");
}