// invoice.js

// ✅ إظهار رسالة تأكيد عند الطباعة
const printButton = document.querySelector(".print-btn");
if (printButton) {
  printButton.addEventListener("click", function () {
    alert("سيتم الآن طباعة الفاتورة ✅");
  });
}

// ✅ إخفاء زر الطباعة أثناء الطباعة
window.addEventListener("beforeprint", function () {
  if (printButton) printButton.style.display = "none";
});

window.addEventListener("afterprint", function () {
  if (printButton) printButton.style.display = "block";
});

// ✅ اختصار لوحة مفاتيح للطباعة بالحرف P
document.addEventListener("keydown", function (e) {
  if (e.key.toLowerCase() === "p") {
    e.preventDefault();
    window.print();
  }
});

// ✅ تأثير تحميل بسيط
window.addEventListener("load", function () {
  const box = document.querySelector(".invoice-box");
  if (box) {
    box.style.opacity = 0;
    setTimeout(() => {
      box.style.transition = "opacity 0.8s";
      box.style.opacity = 1;
    }, 100);
  }
});
