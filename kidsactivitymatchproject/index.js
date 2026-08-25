const navbar = document.getElementById("navbar");
// שינוי עיצוב סרגל הניווט בזמן גלילת העמוד
window.addEventListener("scroll", () => {
  if (window.scrollY > 60) {
    navbar.classList.add("scrolled");
  } else {
    navbar.classList.remove("scrolled");
  }
});

const titles = [
  "לכל ילד מגיע לגלות את הכישרון שלו",
  "פחות מסכים. יותר יצירה.",
  "העתיד מתחיל בחוג הנכון.",
  "כל ילד יכול להצליח במקום שמתאים לו.",
];

let titleIndex = 0;
const changingTitle = document.getElementById("changing-title");
// החלפת הכותרת הראשית אחת לשלוש שניות
setInterval(() => {
  titleIndex = (titleIndex + 1) % titles.length;
  changingTitle.style.opacity = 0;

  setTimeout(() => {
    changingTitle.textContent = titles[titleIndex];
    changingTitle.style.opacity = 1;
  }, 300);
}, 3000);

changingTitle.style.transition = "0.3s";

const counters = document.querySelectorAll(".counter");
let started = false;
// הפעלת אנימציית המספרים כאשר המשתמש מגיע לאזור הנתונים
function startCounters() {
  counters.forEach((counter) => {
    const target = +counter.getAttribute("data-target");
    let count = 0;
    const speed = Math.ceil(target / 80);

    const update = () => {
      count += speed;

      if (count < target) {
        counter.textContent = count + "+";
        requestAnimationFrame(update);
      } else {
        counter.textContent = target + (target === 98 ? "%" : "+");
      }
    };

    update();
  });
}

window.addEventListener("scroll", () => {
  const numbersSection = document.querySelector(".numbers");
  const sectionTop = numbersSection.getBoundingClientRect().top;

  if (!started && sectionTop < window.innerHeight - 100) {
    started = true;
    startCounters();
  }
});
