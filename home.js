// عداد الطلبات مع نبضة خفيفة عند الوصول
let count = 0;
const counter = document.getElementById("counter");

if (counter) {
  const interval = setInterval(() => {
    if (count >= 1250) {
      clearInterval(interval);
      counter.classList.add("pulse-animation");
    }
    counter.textContent = `+${++count} ${
      counter.dataset.lang === "ar" ? "طلب تمت معالجته" : "Orders Processed"
    }`;
  }, 5);
}

// تأثير تحميل الصفحة بلطافة + Slide خفيف
window.addEventListener("load", () => {
  document.body.style.opacity = 0;
  document.body.style.transition = "opacity 1s ease, transform 1s ease";
  document.body.style.transform = "translateY(20px)";
  setTimeout(() => {
    document.body.style.opacity = 1;
    document.body.style.transform = "translateY(0)";
  }, 100);
});

// تأثير ظهور العناصر عند التمرير مع تكبير خفيف
window.addEventListener("scroll", () => {
  document
    .querySelectorAll(
      ".feature-item, .testimonial, .statistics, .add-testimonial"
    )
    .forEach((el) => {
      const pos = el.getBoundingClientRect().top;
      if (pos < window.innerHeight - 50) {
        el.style.opacity = 1;
        el.style.transform = "translateY(0) scale(1)";
        el.style.transition = "opacity 1s ease, transform 1s ease";
      }
    });
});

// التحكم بسلايدر الآراء مع تأثير Fade ناعم
const testimonials = document.querySelectorAll(".testimonial");
const prevBtn = document.getElementById("prevBtn");
const nextBtn = document.getElementById("nextBtn");

let currentIndex = 0;
let autoSlideInterval;

function showTestimonial(index) {
  testimonials.forEach((testimonial, i) => {
    testimonial.style.opacity = 0;
    testimonial.style.transition = "opacity 0.8s ease";
    testimonial.style.display = "none";
  });
  testimonials[index].style.display = "block";
  setTimeout(() => {
    testimonials[index].style.opacity = 1;
  }, 50);
}

function startAutoSlide() {
  autoSlideInterval = setInterval(() => {
    currentIndex = (currentIndex + 1) % testimonials.length;
    showTestimonial(currentIndex);
  }, 5000);
}

function stopAutoSlide() {
  clearInterval(autoSlideInterval);
}

// أول تشغيل للسلايدر
if (testimonials.length > 0) {
  showTestimonial(currentIndex);
  startAutoSlide();
}

// التحكم بأزرار السلايدر
if (prevBtn && nextBtn) {
  prevBtn.addEventListener("click", () => {
    stopAutoSlide();
    currentIndex =
      (currentIndex - 1 + testimonials.length) % testimonials.length;
    showTestimonial(currentIndex);
    startAutoSlide();
  });

  nextBtn.addEventListener("click", () => {
    stopAutoSlide();
    currentIndex = (currentIndex + 1) % testimonials.length;
    showTestimonial(currentIndex);
    startAutoSlide();
  });
}

// إرسال الرأي مع سبينر وإشعار نجاح أنيق
const addTestimonialForm = document.querySelector(".add-testimonial form");

if (addTestimonialForm) {
  addTestimonialForm.addEventListener("submit", (e) => {
    e.preventDefault();
    const submitBtn = addTestimonialForm.querySelector("button[type='submit']");
    if (submitBtn) {
      const originalText = submitBtn.innerHTML;

      // سبينر عند الإرسال
      submitBtn.disabled = true;
      submitBtn.innerHTML = `
        <span class="spinner" style="
          width: 18px;
          height: 18px;
          border: 2px solid #fff;
          border-top: 2px solid transparent;
          border-radius: 50%;
          display: inline-block;
          animation: spin 1s linear infinite;
          margin-right: 8px;
        "></span> جاري الإرسال...`;
      submitBtn.style.opacity = 0.7;

      // تأكيد الإرسال
      setTimeout(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
        submitBtn.style.opacity = 1;
        alert("✅ تم إرسال رأيك بنجاح! شكراً لك.");
        addTestimonialForm.submit();
      }, 1500);
    }
  });
}

// إنشاء حركة دوران للسبينر وحركة نبضة للعداد
const style = document.createElement("style");
style.innerHTML = `
@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}
@keyframes pulse {
  0%, 100% { transform: scale(1); }
  50% { transform: scale(1.05); }
}
.pulse-animation {
  animation: pulse 1s infinite;
}
`;
document.head.appendChild(style);
