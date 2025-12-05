document.addEventListener("DOMContentLoaded", function() {
    const cartBody = document.getElementById("cart-body");
    const totalAmount = document.getElementById("total-amount");

    // Tính tổng tiền
    function updateTotal() {
        let total = 0;
        const rows = cartBody.querySelectorAll("tr");
        rows.forEach(row => {
            const price = parseInt(row.querySelector(".price").innerText);
            const qty = parseInt(row.querySelector(".quantity").value);
            const subtotal = price * qty;
            row.querySelector(".subtotal").innerText = subtotal.toLocaleString();
            total += subtotal;
        });
        totalAmount.innerText = total.toLocaleString();
    }

    // Xử lý thay đổi số lượng
    cartBody.addEventListener("input", function(e) {
        if(e.target.classList.contains("quantity")) {
            const val = parseInt(e.target.value);
            if(val < 1) e.target.value = 1;
            updateTotal();
        }
    });

    // Xử lý xóa sản phẩm
    cartBody.addEventListener("click", function(e) {
        if(e.target.classList.contains("remove-btn")) {
            const row = e.target.closest("tr");
            row.remove();
            updateTotal();
        }
    });

    // Thanh toán
    const checkoutBtn = document.getElementById("checkout-btn");
    checkoutBtn.addEventListener("click", function() {
        if(cartBody.children.length === 0) {
            alert("Giỏ hàng trống!");
            return;
        }
        alert("Đã đặt hàng thành công (demo).");
        cartBody.innerHTML = "";
        updateTotal();
    });

    // Khởi tạo tổng tiền khi load
    updateTotal();
});
