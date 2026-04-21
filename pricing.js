// تأثير ظهور تدريجي لكل خطة
window.addEventListener("load", () => {
  const plans = document.querySelectorAll(".plan");
  plans.forEach((plan, i) => {
    plan.style.opacity = 0;
    plan.style.transform = "translateY(30px)";
    setTimeout(() => {
      plan.style.transition = "all 0.8s ease";
      plan.style.opacity = 1;
      plan.style.transform = "translateY(0)";
    }, 300 + i * 200);
  });
});

// تأثير تمرير Scroll - إظهار الخطة عند الاقتراب منها
window.addEventListener("scroll", () => {
  document.querySelectorAll(".plan").forEach((plan) => {
    const pos = plan.getBoundingClientRect().top;
    if (pos < window.innerHeight - 100) {
      plan.style.opacity = 1;
      plan.style.transform = "translateY(0)";
    }
  });
});

// تأثير نبض على زر "اشترك الآن"
document.querySelectorAll(".btn").forEach((btn) => {
  btn.addEventListener("mouseenter", () => {
    btn.style.animation = "pulseBtn 0.6s";
  });

  btn.addEventListener("animationend", () => {
    btn.style.animation = "none";
  });
});
