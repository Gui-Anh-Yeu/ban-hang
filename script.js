// Lấy các element
const searchInput = document.getElementById('search-input');
const searchBtn = document.getElementById('search-btn');
const products = Array.from(document.getElementsByClassName('product-box'));
const categoryBtns = Array.from(document.getElementsByClassName('category-btn'));

let currentCategory = 'all';

// Hàm lọc sản phẩm với hiệu ứng fade
function filterProducts() {
    const keyword = searchInput.value.trim().toLowerCase();

    products.forEach(product => {
        const name = product.querySelector('h3').innerText.toLowerCase();
        const category = product.getAttribute('data-category');
        const matchCategory = currentCategory === 'all' || category === currentCategory;
        const matchKeyword = name.includes(keyword);

        if(matchCategory && matchKeyword) {
            // Fade in
            product.style.display = 'inline-block';
            product.style.opacity = 0;
            setTimeout(() => { product.style.opacity = 1; }, 50);
        } else {
            // Fade out
            product.style.opacity = 0;
            setTimeout(() => { product.style.display = 'none'; }, 300);
        }
    });
}

// Tìm kiếm khi nhấn nút hoặc Enter
searchBtn.addEventListener('click', filterProducts);
searchInput.addEventListener('keypress', (e) => {
    if(e.key === 'Enter') filterProducts();
});

// Lọc theo danh mục
categoryBtns.forEach(btn => {
    btn.addEventListener('click', () => {
        categoryBtns.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        currentCategory = btn.getAttribute('data-category');

        // Nếu chọn "Tất cả", reset search
        if(currentCategory === 'all') searchInput.value = '';

        filterProducts();
    });
});

// Thêm hiệu ứng CSS chuyển đổi
products.forEach(product => {
    product.style.transition = "opacity 0.3s ease";
});
