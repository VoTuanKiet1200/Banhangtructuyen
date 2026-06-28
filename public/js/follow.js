document.addEventListener('click', function (e) {

    const button = e.target.closest('.follow-btn');
    if (!button) return;

    if (button.disabled) return;
    button.disabled = true;

    let userId = button.dataset.id;

    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    if (!csrfMeta) {
        console.error("Không tìm thấy CSRF token");
        button.disabled = false;
        return;
    }

    const csrfToken = csrfMeta.content;

    fetch(window.baseUrl + "/follow/" + userId, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        }
    })
        .then(res => {

            if (!res.ok) {
                throw new Error("HTTP status " + res.status);
            }

            return res.json();
        })
        .then(data => {

            if (data.success) {

                let allButtons = document.querySelectorAll(
                    '.follow-btn[data-id="' + userId + '"]'
                );

                allButtons.forEach(btn => {

                    if (data.following) {
                        btn.classList.remove('btn-primary');
                        btn.classList.add('btn-secondary');
                        btn.textContent = 'Đang theo dõi';
                    } else {
                        btn.classList.remove('btn-secondary');
                        btn.classList.add('btn-primary');
                        btn.textContent = 'Theo dõi';
                    }

                });

                let countEl = document.getElementById('follower-count');
                if (countEl && data.follower_count !== undefined) {
                    countEl.textContent = data.follower_count;
                }
            }
        })
        .catch(err => {
            console.error("Lỗi follow:", err);
            alert("Có lỗi xảy ra. Kiểm tra console.");
        })
        .finally(() => {
            button.disabled = false;
        });

});