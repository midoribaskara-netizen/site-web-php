// Dark mode + changement image perso
function changemode() {
    const body = document.body;
    const btn = document.getElementById("mode-btn");
    const persoImg = document.getElementById("perso-img");
    const bannerImg = document.getElementById("banner-img");


    body.classList.toggle("dark-mode");
    btn.textContent = body.classList.contains("dark-mode") ? "Mode Family" : "Mode Espion";

    if(body.classList.contains("dark-mode")) {
        persoImg.src = "../img/F.png"; // Image mode espion
        bannerImg.src = "../img/sp.png";
    } else {
        persoImg.src = "../img/anyaaaaa.png"; // Image normale
        bannerImg.src = "../img/spy.png";
    }
}

// Menu burger
const hamMenu = document.querySelector('.ham-menu');
const burgerMenu = document.querySelector('.burger-menu');

hamMenu.addEventListener('click', () => {
    hamMenu.classList.toggle('active');
    burgerMenu.classList.toggle('active');
});

burgerMenu.addEventListener('click', () => {
    hamMenu.classList.remove('active');
    burgerMenu.classList.remove('active');
});


// Météo API
 document.getElementById("getWeather").addEventListener('click', () => 
    {
        const city = document.getElementById('city').value || 'Nice';
        const url = `weather.php?city=${city}`; // appel du script php

        fetch(url)
            .then(response => {
                if ( !response.ok) {
                    throw new Error('Erreur réseau ou api');
                }

                return response.json();
            })
            .then(data => {
                const weatherDiv = document.getElementById('weather');

                weatherDiv.innerHTML =`
                    <p><strong>Ville : </strong>${data.name}</p>
                    <p><strong>Météo : </strong>${data.weather[0].description}</p>
                    <p><strong>Température : </strong>${data.main.temp} °C</p>
                    <p><strong>Humidité : </strong>${data.main.humidity}%</p>
                `;
            })
            .catch(error =>{
                console.log(error);
                document.getElementById('weather').innerText = "Erreur lors de la récupération des données";
            })
    })
