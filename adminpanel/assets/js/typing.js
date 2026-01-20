const text = "Health is the real wealth of life. Without good health, success has no value.";
const textBox = document.getElementById("text-box");
const input = document.getElementById("input");

let time = 60;
let timer;
let charIndex = 0;
let errors = 0;
let started = false;

/* Render text */
function renderText() {
    textBox.innerHTML = "";
    text.split("").forEach((char, index) => {
        let span = document.createElement("span");
        span.innerText = char;
        if (index === 0) span.classList.add("active");
        textBox.appendChild(span);
    });
}

renderText();

function startTest() {
    input.value = "";
    input.disabled = false;
    input.focus();

    charIndex = 0;
    errors = 0;
    time = 60;

    document.getElementById("time").innerText = time;

    if (!started) {
        started = true;
        timer = setInterval(() => {
            time--;
            document.getElementById("time").innerText = time;
            if (time <= 0) finishTest();
        }, 1000);
    }
}

input.addEventListener("input", () => {
    const chars = textBox.querySelectorAll("span");
    let typed = input.value.split("");

    errors = 0;

    chars.forEach((span, index) => {
        let char = typed[index];

        if (char == null) {
            span.classList.remove("correct", "wrong");
        } else if (char === span.innerText) {
            span.classList.add("correct");
            span.classList.remove("wrong");
        } else {
            span.classList.add("wrong");
            span.classList.remove("correct");
            errors++;
        }
    });

    charIndex = typed.length;

    chars.forEach(span => span.classList.remove("active"));
    if (chars[charIndex]) chars[charIndex].classList.add("active");

    updateStats();
});

function updateStats() {
    let typedChars = input.value.length;
    let wpm = Math.round((typedChars / 5) / ((60 - time) / 60 || 1));
    let cpm = typedChars;
    let accuracy = Math.max(0, Math.round(((typedChars - errors) / typedChars) * 100));

    document.getElementById("wpm").innerText = wpm || 0;
    document.getElementById("cpm").innerText = cpm;
    document.getElementById("accuracy").innerText = accuracy + "%";
}

function finishTest() {
    clearInterval(timer);
    input.disabled = true;
    started = false;
}
