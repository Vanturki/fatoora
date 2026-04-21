// menu.js

// تأثير تمرير على بطاقات القائمة
window.addEventListener("scroll", function () {
  const cards = document.querySelectorAll(".menu-card");
  cards.forEach((card) => {
    const top = card.getBoundingClientRect().top;
    if (top < window.innerHeight - 50) {
      card.style.opacity = 1;
      card.style.transform = "translateY(0)";
    }
  });
});

// تأثير تحميل للصفحة
window.addEventListener("load", function () {
  document.body.style.opacity = "1";
});

// إعداد تحكم الكمية
document.addEventListener("DOMContentLoaded", function () {
  const quantityBoxes = document.querySelectorAll(".quantity-box");

  quantityBoxes.forEach((box) => {
    const input = box.querySelector(".qty-input");

    // إضافة أزرار + و - إذا غير موجودة
    if (!box.querySelector(".qty-btn.minus")) {
      const minus = document.createElement("button");
      minus.className = "qty-btn minus";
      minus.textContent = "-";
      box.insertBefore(minus, input);
    }

    if (!box.querySelector(".qty-btn.plus")) {
      const plus = document.createElement("button");
      plus.className = "qty-btn plus";
      plus.textContent = "+";
      box.appendChild(plus);
    }

    const minusBtn = box.querySelector(".qty-btn.minus");
    const plusBtn = box.querySelector(".qty-btn.plus");

    if (minusBtn && plusBtn && input) {
      minusBtn.addEventListener("click", (e) => {
        e.preventDefault();
        let currentQty = parseInt(input.value);
        if (currentQty > 0) {
          input.value = --currentQty;
        }
      });

      plusBtn.addEventListener("click", (e) => {
        e.preventDefault();
        let currentQty = parseInt(input.value);
        input.value = ++currentQty;
      });

      // منع الكمية السالبة
      input.addEventListener("input", () => {
        if (parseInt(input.value) < 0) input.value = 0;
      });
    }
  });

  // إزالة الأصناف ذات الكمية 0 قبل الإرسال
  const form = document.querySelector("form");
  form.addEventListener("submit", function () {
    document.querySelectorAll(".menu-card").forEach((card) => {
      const qtyInput = card.querySelector(".qty-input");
      if (qtyInput && parseInt(qtyInput.value) === 0) {
        card.querySelectorAll("input, select").forEach((el) => {
          el.disabled = true;
        });
      }
    });
  });

  // رسالة Toast عند الضغط على زر الطلب
  const buttons = document.querySelectorAll(".btn-order");
  buttons.forEach((btn) => {
    btn.addEventListener("click", function () {
      const toast = document.createElement("div");
      toast.className = "toast-message";
      toast.innerHTML =
        document.documentElement.lang === "ar"
          ? "✅ تم إضافة الطلب بنجاح!"
          : "✅ Order added successfully!";
      document.body.appendChild(toast);
      setTimeout(() => toast.classList.add("show"), 10);
      setTimeout(() => {
        toast.classList.remove("show");
        setTimeout(() => document.body.removeChild(toast), 300);
      }, 3000);
    });
  });

  // تحديث السعر تلقائيًا عند تغيير نوع الطلب
  const mealToggles = document.querySelectorAll(
    "input[type='radio'][name*='meal_type']"
  );
  mealToggles.forEach((radio) => {
    radio.addEventListener("change", function () {
      const card = radio.closest(".menu-card");
      const basePrice = parseFloat(card.dataset.basePrice);
      const extraPrice = parseFloat(card.dataset.extraPrice);
      const finalPriceInput = card.querySelector("input[name*='[price]']");

      if (radio.value === "meal") {
        finalPriceInput.value = (basePrice + extraPrice).toFixed(2);
      } else {
        finalPriceInput.value = basePrice.toFixed(2);
      }

      card.classList.add("selected-card");
      setTimeout(() => card.classList.remove("selected-card"), 1000);
    });
  });

  // تحديث السعر عند تحميل الصفحة
  document.querySelectorAll(".menu-card").forEach((card) => {
    const basePrice = parseFloat(card.dataset.basePrice);
    const extraPrice = parseFloat(card.dataset.extraPrice);
    const mealRadio = card.querySelector("input[type='radio'][value='meal']");
    const sandwichRadio = card.querySelector(
      "input[type='radio'][value='sandwich']"
    );
    const finalPriceInput = card.querySelector("input[name*='[price]']");

    if (mealRadio && mealRadio.checked) {
      finalPriceInput.value = (basePrice + extraPrice).toFixed(2);
    } else if (sandwichRadio && sandwichRadio.checked) {
      finalPriceInput.value = basePrice.toFixed(2);
    }
  });
});
