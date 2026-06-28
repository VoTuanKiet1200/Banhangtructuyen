function toggleContent(btn) {
    const p = btn.previousElementSibling;

    const full = JSON.parse(p.dataset.full);
    const short = JSON.parse(p.dataset.short);

    const isOpen = btn.dataset.open === "1";


    p.style.transition = "all .15s ease";

    if (isOpen) {
        p.innerText = short;
        btn.dataset.open = "0";
        btn.textContent = "Xem thêm";
    } else {
        p.innerText = full;
        btn.dataset.open = "1";
        btn.textContent = "Thu gọn";
    }
}
