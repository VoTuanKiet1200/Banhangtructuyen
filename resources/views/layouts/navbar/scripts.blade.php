<script>
    function toggleThongBao() {
        const box = document.getElementById('notification-box');
        const dot = document.getElementById('notifyDot');
        const isOpen = box.style.display === 'block';

        box.style.display = isOpen ? 'none' : 'block';

        if (!isOpen && dot && dot.style.display !== 'none') {
            fetch("{{ route('thongbao.danhdau') }}", {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}",
                        "Content-Type": "application/json",
                    },
                    body: JSON.stringify({})
                })
                .then(r => r.json())
                .then(data => {
                    if (data.success) dot.style.display = "none";
                });
        }
    }
    window.addEventListener('click', function(e) {
        const icon = document.querySelector('.notification-icon');
        const box = document.getElementById('notification-box');
        if (icon && box && !icon.contains(e.target) && !box.contains(e.target)) {
            box.style.display = 'none';
        }
    });
</script>


<script>
    document.addEventListener("DOMContentLoaded", () => {
        const dot = document.getElementById("cartDotgh");
        if (dot) dot.style.display = "block";
    });

    function toggleCart() {
        const cartBox = document.getElementById("cart-box");
        const overlay = document.getElementById("overlay-cart");
        const isOpen = cartBox.style.display === "block";
        cartBox.style.display = isOpen ? "none" : "block";
        overlay.style.display = isOpen ? "none" : "block";
    }

    function closeCart() {
        const cartBox = document.getElementById("cart-box");
        const overlay = document.getElementById("overlay-cart");
        if (cartBox) cartBox.style.display = "none";
        if (overlay) overlay.style.display = "none";
    }

    function hienDotGioHang(quantity = null) {
        const cartIcon = document.getElementById("cartIcon");
        if (!cartIcon) return;

        let dot = document.getElementById("cartDotgh");
        if (!dot) {
            dot = document.createElement("span");
            dot.id = "cartDotgh";
            dot.classList.add("dot");
            cartIcon.appendChild(dot);
            dot.textContent = "0";
        }

        let current = parseInt(dot.textContent || "0", 10);
        current = (quantity === null) ? (current + 1) : quantity;

        dot.textContent = current;
        dot.style.display = current > 0 ? "block" : "none";
    }

    async function updateQuantity(event, form) {
        event.preventDefault();
        event.stopPropagation();

        const url = form.action;
        const parent = form.closest(".quantity-control");
        const itemRow = form.closest(".cart-item");
        const qtySpan = parent.querySelector(".qty");
        const total = itemRow.querySelector(".item-total");

        const currentQty = parseInt(qtySpan.textContent || "1", 10);
        const maxQty = parseInt(parent.dataset.max || "0", 10);

        if (url.includes("tang") && currentQty >= maxQty) {
            alert(`Số lượng vượt quá tồn kho. Hiện chỉ còn ${maxQty} sản phẩm.`);
            return false;
        }

        try {
            const response = await fetch(url, {
                method: "PATCH",
                headers: {
                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                    "Accept": "application/json"
                },
            });

            const data = await response.json();

            if (data.error) {
                alert(data.error);
                return false;
            }

            if (data.deleted) {
                itemRow.remove();
            } else if (data.success) {
                qtySpan.textContent = data.so_luong;
                total.textContent = data.tong;
            }

            const allQty = Array.from(document.querySelectorAll(".qty"))
                .reduce((sum, el) => sum + parseInt(el.textContent || 0), 0);

            hienDotGioHang(allQty);
        } catch (error) {
            console.error("Lỗi cập nhật giỏ hàng:", error);
        }

        return false;
    }

    function goToProduct(url) {
        window.location.href = url;
    }

    function formatVND(n) {
        return (n || 0).toLocaleString('vi-VN') + '₫';
    }

    function calcSelected() {
        const checks = Array.from(document.querySelectorAll(".cart-select"));
        let count = 0,
            total = 0;


        checks.forEach(chk => {
            if (chk.checked) {
                count++;
                const unit = parseInt(chk.dataset.unit || "0", 10);
                const qty = parseInt(chk.dataset.qty || "0", 10);
                total += unit * qty;
            }
        });


        const countEl = document.getElementById("selectedCount");
        const totalEl = document.getElementById("selectedTotal");
        const btn = document.getElementById("btnCheckoutSelected");

        if (countEl) countEl.textContent = count;
        if (totalEl) totalEl.textContent = formatVND(total);


        if (btn) btn.disabled = (count === 0);


        const selectAll = document.getElementById("cartSelectAll");
        if (selectAll) {
            const all = checks.length > 0 && checks.every(c => c.checked);
            const any = checks.some(c => c.checked);
            selectAll.indeterminate = (!all && any);
            selectAll.checked = all;
        }
    }

    document.addEventListener("change", (e) => {
        if (e.target.classList.contains("cart-select")) calcSelected();
        if (e.target.id === "cartSelectAll") {
            document.querySelectorAll(".cart-select").forEach(c => c.checked = e.target.checked);
            calcSelected();
        }
    });

    document.addEventListener("submit", (e) => {
        if (e.target?.id !== "checkoutSelectedForm") return;

        const container = document.getElementById("selectedInputs");
        if (!container) return;

        const selected = Array.from(document.querySelectorAll(".cart-select:checked"))
            .map(c => c.value);

        if (selected.length === 0) {
            e.preventDefault();
            alert("Vui lòng chọn sản phẩm muốn mua.");
            return;
        }

        container.innerHTML = "";
        selected.forEach(id => {
            container.insertAdjacentHTML(
                "beforeend",
                `<input type="hidden" name="selected[]" value="${id}">`
            );
        });
    });

    document.addEventListener("DOMContentLoaded", () => calcSelected());

    const _oldUpdateQuantity = window.updateQuantity;
    window.updateQuantity = async function(event, form) {
        const result = await _oldUpdateQuantity(event, form);
        const itemRow = form.closest(".cart-item");
        if (itemRow) {
            const qtySpan = itemRow.querySelector(".qty");
            const chk = itemRow.querySelector(".cart-select");
            if (chk && qtySpan) chk.dataset.qty = qtySpan.textContent.trim();
        }
        calcSelected();
        return result;
    };
</script>
