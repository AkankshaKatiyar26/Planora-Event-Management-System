
const highlights = [
  { title: "10+ Years", desc: "of Event Excellence" },
  { title: "1000+", desc: "Successful Events" },
  { title: "500+", desc: "Trusted Clients" },
  { title: "Pan-India", desc: "Presence" }
];

const highlightContainer = document.getElementById("highlight-cards");
if (highlightContainer) {
  highlights.forEach(item => {
    const card = document.createElement("div");
    card.className = "card";
    card.innerHTML = `<h3>${item.title}</h3><p>${item.desc}</p>`;
    highlightContainer.appendChild(card);
  });
}

const form = document.getElementById("contactForm");
if (form) {
  form.addEventListener("submit", function (e) {
    e.preventDefault();
    document.getElementById("formMessage").innerText =
      "✅ Thank you! We will contact you soon.";
    form.reset();
  });
}

const faqQuestions = document.querySelectorAll(".faq-question");
faqQuestions.forEach(q => {
  q.addEventListener("click", () => {
    q.nextElementSibling.classList.toggle("show");
  });
});
