let current = 0;

const questions = [
    { key: "pola_makan", text: "Seberapa sering Anda makan manis?" },
    { key: "aktivitas_fisik", text: "Seberapa sering Anda olahraga?" },
    { key: "merokok", text: "Seberapa sering Anda merokok?" },
    { key: "alkohol", text: "Seberapa sering Anda konsumsi alkohol?" },
];

let answers = {};

// load pertama
document.addEventListener("DOMContentLoaded", () => {
    showQuestion();
});

function showQuestion() {
    const q = questions[current];

    document.getElementById("question").innerText = q.text;

    const options = document.querySelectorAll(".option");

    options.forEach((el, i) => {
        el.onclick = () => selectAnswer(i + 1);
    });
}

function selectAnswer(value) {
    const key = questions[current].key;

    answers[key] = value;

    console.log(answers); // DEBUG

    setTimeout(() => {
        current++;

        if (current < questions.length) {
            showQuestion();
        } else {
            submitForm();
        }
    }, 500);
}

function submitForm() {
    console.log("FINAL:", answers);

    fetch("/submit", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]')
                .content,
        },
        body: JSON.stringify(answers),
    })
        .then((res) => res.json())
        .then((data) => {
            window.location.href = "/hasil/" + data.id;
        });
}
