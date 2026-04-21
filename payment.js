function toggleCardOptions() {
  const method = document.getElementById("payment_method").value;
  document.getElementById("card_options").style.display =
    method === "card" ? "block" : "none";
}

// تأكد أن تعمل عند تحميل الصفحة أيضًا
document.addEventListener("DOMContentLoaded", () => {
  toggleCardOptions(); // تظهر حسب القيمة الحالية
  document
    .getElementById("payment_method")
    .addEventListener("change", toggleCardOptions);
});
