import './bootstrap';

const btn = document.getElementById("btn")
const btnIcon = document.getElementById("icon")
const alertNotification = document.getElementById("alert") 

function initTheme() {
    let theme = localStorage.getItem("theme") || "light";
    document.body.setAttribute("data-theme", theme)
}

btn.addEventListener("click", () => {
    let currentTheme = localStorage.getItem("theme");
    if(currentTheme === "dark") {
        localStorage.setItem("theme", "light")
        document.body.setAttribute("data-theme", "light")
        btnIcon.classList.remove("fa-sun")
        btnIcon.classList.add("fa-moon")
    } else {
        localStorage.setItem("theme", "dark")
        document.body.setAttribute("data-theme", "dark")
        btnIcon.classList.remove("fa-moon")
        btnIcon.classList.add("fa-sun")
    }
})

initTheme()

// Faire disparaitre les notifs au bout de 3s
setTimeout(() => {
    alertNotification.style.display = "none"
}, 3000);