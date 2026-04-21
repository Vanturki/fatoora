// about.js

// تأثير تحميل الصفحة بلطافة
window.addEventListener("load", () => {
  document.body.style.opacity = 0;
  document.body.style.transition = "opacity 1s ease";
  setTimeout(() => {
    document.body.style.opacity = 1;
  }, 100);
});

// تأثير ظهور محتوى صفحة "About" بسلاسة عند التمرير
window.addEventListener("scroll", () => {
  document.querySelectorAll(".about-container").forEach((el) => {
    const pos = el.getBoundingClientRect().top;
    if (pos < window.innerHeight - 50) {
      el.style.opacity = 1;
      el.style.transform = "translateY(0)";
      el.style.transition = "opacity 1s ease, transform 1s ease";
    }
  });
});

// حركة تفاعلية لأيقونات التواصل الاجتماعي
const socialIcons = document.querySelectorAll(".social-icons a img");

socialIcons.forEach((icon) => {
  icon.addEventListener("mouseenter", () => {
    icon.style.transform = "scale(1.2)";
    icon.style.transition = "transform 0.3s ease";
  });

  icon.addEventListener("mouseleave", () => {
    icon.style.transform = "scale(1)";
  });
});

// تصغير صورة وسائل الدفع لتظهر بحجم متناسق
const paymentImage = document.querySelector(".footer-payments img");
if (paymentImage) {
  paymentImage.style.maxHeight = "35px";
  paymentImage.style.objectFit = "contain";
}
