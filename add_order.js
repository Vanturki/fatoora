document.addEventListener("DOMContentLoaded", function () {
  const itemSelect = document.getElementById("itemSelect");
  const quantityInput = document.getElementById("quantityInput");
  const mealTypeRadios = document.querySelectorAll('input[name="meal_type"]');
  const totalDisplay = document.getElementById("totalDisplay");

  function calculateTotal() {
    const selectedOption = itemSelect.options[itemSelect.selectedIndex];
    const basePrice = parseFloat(selectedOption.dataset.price);
    const quantity = parseInt(quantityInput.value) || 1;
    let adjustedPrice = basePrice;

    // تعديل السعر حسب نوع الوجبة
    const selectedMealType = document.querySelector(
      'input[name="meal_type"]:checked'
    );
    if (selectedMealType && selectedMealType.value === "meal") {
      adjustedPrice += 5; // زيادة سعر الوجبة بـ 5 ريال مثلاً
    }

    const total = adjustedPrice * quantity;
    totalDisplay.textContent = `Total: ${total.toFixed(2)} SAR`;
  }

  // عند تغيير أي من الخيارات
  itemSelect.addEventListener("change", calculateTotal);
  quantityInput.addEventListener("input", calculateTotal);
  mealTypeRadios.forEach((radio) => {
    radio.addEventListener("change", calculateTotal);
  });

  // تشغيل الحساب أول مرة
  calculateTotal();
});
