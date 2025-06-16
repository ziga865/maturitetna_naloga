
function odpriModal() {
    document.getElementById("modalDodaj").style.display = "block";
}

function zapriModal() {
    document.getElementById("modalDodaj").style.display = "none";
}

window.onclick = function(event) {
    const modal = document.getElementById("modalDodaj");
    if (event.target === modal) {
        modal.style.display = "none";
    }
}


function odpriUrediModal(id, ime, priimek, vloga, predmet, uporabnisko_ime) {
    document.getElementById("uredi-id").value = id;
    document.getElementById("uredi-ime").value = ime;
    document.getElementById("uredi-priimek").value = priimek;
    document.getElementById("uredi-vloga").value = vloga;
    document.getElementById("uredi-predmet").value = predmet;
    document.getElementById("uredi-uporabnisko_ime").value = uporabnisko_ime;

    document.getElementById("modalUredi").style.display = "block";
}

window.onclick = function(event) {
    const modal = document.getElementById("modalUredi");
    if (event.target === modal) {
        modal.style.display = "none";
    }
}

function zapriModalUredi() {
    document.getElementById("modalUredi").style.display = "none";
}
