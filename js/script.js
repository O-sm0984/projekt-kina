
const normalne = document.getElementById("normalne");
const ulgowe = document.getElementById("ulgowe");
const oblicz = document.getElementById("oblicz");
const wynik = document.getElementById("wynik");

if (normalne && ulgowe && oblicz && wynik) {

    oblicz.addEventListener("click", function() {

        const liczbaNormalnych = Number(normalne.value);
        const liczbaUlgowych = Number(ulgowe.value);

        if (
            normalne.value === "" ||
            ulgowe.value === "" ||
            liczbaNormalnych < 0 ||
            liczbaUlgowych < 0
        ) {
            wynik.textContent = "Podaj prawidłową liczbę biletów!";
            return;
        }

        const cenaNormalnych = liczbaNormalnych * 30;
        const cenaUlgowych = liczbaUlgowych * 22;
        const suma = cenaNormalnych + cenaUlgowych;

        wynik.textContent = "Cena: " + suma + " zł";
    });

}

// Formularz rezerwacji
const formularz = document.getElementById("formularz");
const komunikat = document.getElementById("komunikat");

if (formularz && komunikat) {

    formularz.addEventListener("submit", function(event) {

        event.preventDefault();

        komunikat.textContent =
            "Formularz wypełniony poprawnie!";

        komunikat.style.color = "lightgreen";

        formularz.reset();
    });

}

// Galeria zdjęć
const galeria = document.querySelector(".galeria");
const podglad = document.querySelector("#podglad");
const duzeZdjecie = document.querySelector("#duzeZdjecie");

if (galeria && podglad && duzeZdjecie) {

  galeria.querySelectorAll("img").forEach(function(zdjecie) {

    zdjecie.addEventListener("click", function() {

        duzeZdjecie.src = zdjecie.src;
        podglad.classList.add("aktywny");

    });

});
podglad.addEventListener("click", function(event) {
    if (event.target === podglad) {
        podglad.classList.remove("aktywny");
    }
});
}

