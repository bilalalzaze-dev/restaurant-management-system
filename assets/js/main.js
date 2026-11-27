document.addEventListener('DOMContentLoaded', () => {
    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '';

    // 1. قائمة التنقل للهواتف
    const navToggle = document.getElementById('navToggle');
    const navLinks = document.getElementById('navLinks');
    if (navToggle && navLinks) {
        navToggle.addEventListener('click', () => {
            navLinks.classList.toggle('show');
        });
    }

    // 2. فلترة البطاقات في الصفحة الرئيسية (index.php) بدون إعادة تحميل
    const categoryTabs = document.querySelectorAll('#menuCategoryTabs .tab-btn');
    const menuCards = document.querySelectorAll('#menuCardsGrid .menu-card');
    const noFilterResults = document.getElementById('noFilterResults');

    if (categoryTabs.length > 0 && menuCards.length > 0) {
        categoryTabs.forEach(btn => {
            btn.addEventListener('click', () => {
                categoryTabs.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');

                const selectedCategory = btn.getAttribute('data-category');
                let visibleCount = 0;

                menuCards.forEach(card => {
                    const cardCategory = card.getAttribute('data-category');
                    if (selectedCategory === 'all' || cardCategory === selectedCategory) {
                        card.style.display = 'flex';
                        visibleCount++;
                    } else {
                        card.style.display = 'none';
                    }
                });

                if (noFilterResults) {
                    noFilterResults.style.display = visibleCount === 0 ? 'block' : 'none';
                }
            });
        });
    }

    // 3. نافذة المعاينة السريعة للصنف عند النقر على البطاقة
    const itemModal = document.getElementById('itemModal');
    const modalCloseBtn = document.getElementById('modalCloseBtn');

    function openItemModal(card) {
        if (!itemModal) return;
        const modalImage = document.getElementById('modalImage');
        const modalCategory = document.getElementById('modalCategory');
        const modalStatus = document.getElementById('modalStatus');
        const modalTitle = document.getElementById('modalTitle');
        const modalPrice = document.getElementById('modalPrice');
        const modalDescription = document.getElementById('modalDescription');

        const statusVal = card.getAttribute('data-status') || '';
        modalImage.src = card.getAttribute('data-image') || '';
        modalImage.alt = card.getAttribute('data-name') || '';
        modalCategory.textContent = card.getAttribute('data-category') || '';
        modalStatus.textContent = statusVal;
        modalStatus.className = 'badge-status ' + (statusVal === 'متوفر' ? 'status-available' : 'status-unavailable');
        modalTitle.textContent = card.getAttribute('data-name') || '';
        modalPrice.textContent = card.getAttribute('data-price') || '';
        modalDescription.textContent = card.getAttribute('data-description') || '';

        itemModal.classList.add('open');
        itemModal.setAttribute('aria-hidden', 'false');
    }

    function closeItemModal() {
        if (!itemModal) return;
        itemModal.classList.remove('open');
        itemModal.setAttribute('aria-hidden', 'true');
    }

    if (menuCards.length > 0 && itemModal) {
        menuCards.forEach(card => {
            card.addEventListener('click', () => openItemModal(card));
            card.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    openItemModal(card);
                }
            });
        });

        if (modalCloseBtn) {
            modalCloseBtn.addEventListener('click', closeItemModal);
        }

        itemModal.addEventListener('click', (e) => {
            if (e.target === itemModal) {
                closeItemModal();
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && itemModal.classList.contains('open')) {
                closeItemModal();
            }
        });
    }

    // 4. التحقق من صحة نموذج تسجيل الدخول
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', (e) => {
            let isValid = true;
            const usernameInput = document.getElementById('username');
            const passwordInput = document.getElementById('password');
            const usernameError = document.getElementById('usernameError');
            const passwordError = document.getElementById('passwordError');

            if (usernameError) usernameError.textContent = '';
            if (passwordError) passwordError.textContent = '';

            if (!usernameInput || !usernameInput.value.trim()) {
                if (usernameError) usernameError.textContent = 'يرجى إدخال اسم المستخدم.';
                isValid = false;
            }
            if (!passwordInput || !passwordInput.value) {
                if (passwordError) passwordError.textContent = 'يرجى إدخال كلمة المرور.';
                isValid = false;
            }

            if (!isValid) {
                e.preventDefault();
            }
        });
    }

    // 5. التحقق من صحة المدخلات من جهة العميل (إضافة وتعديل)
    const itemForm = document.getElementById('itemForm');
    if (itemForm) {
        itemForm.addEventListener('submit', (e) => {
            let isValid = true;

            const nameInput = document.getElementById('name');
            const categoryInput = document.getElementById('category');
            const priceInput = document.getElementById('price');
            const imageInput = document.getElementById('image');

            const nameError = document.getElementById('nameError');
            const categoryError = document.getElementById('categoryError');
            const priceError = document.getElementById('priceError');
            const imageError = document.getElementById('imageError');

            [nameError, categoryError, priceError, imageError].forEach(el => {
                if (el) el.textContent = '';
            });

            if (!nameInput || !nameInput.value.trim()) {
                if (nameError) nameError.textContent = 'يرجى إدخال اسم الصنف.';
                isValid = false;
            }

            if (!categoryInput || !categoryInput.value) {
                if (categoryError) categoryError.textContent = 'يرجى اختيار الفئة.';
                isValid = false;
            }

            const priceVal = priceInput ? parseFloat(priceInput.value) : NaN;
            if (isNaN(priceVal) || priceVal <= 0) {
                if (priceError) priceError.textContent = 'يجب أن يكون السعر رقماً موجباً أكبر من الصفر.';
                isValid = false;
            }

            if (imageInput && imageInput.files.length > 0) {
                const file = imageInput.files[0];
                const maxSize = 2 * 1024 * 1024;
                if (file.size > maxSize) {
                    if (imageError) imageError.textContent = 'حجم الصورة يتجاوز الحد المسموح (2 ميجابايت).';
                    isValid = false;
                }
            }

            if (!isValid) {
                e.preventDefault();
            }
        });

        const resetBtn = document.getElementById('resetFormBtn');
        if (resetBtn) {
            resetBtn.addEventListener('click', () => {
                document.querySelectorAll('.error-msg').forEach(el => {
                    el.textContent = '';
                });
            });
        }
    }

    // 6. فلترة وبحث فوري في صفحة إدارة القائمة (manage_menu.php) بدون إعادة تحميل
    const adminCategoryFilter = document.getElementById('adminCategoryFilter');
    const adminSearchInput = document.getElementById('adminSearchInput');
    const tableRows = document.querySelectorAll('#menuTable tbody tr[data-category]');
    const emptyTableFilterMsg = document.getElementById('emptyTableFilterMsg');

    function filterAdminTable() {
        const selectedCat = adminCategoryFilter ? adminCategoryFilter.value : 'all';
        const searchText = adminSearchInput ? adminSearchInput.value.trim().toLowerCase() : '';
        let visibleRows = 0;

        tableRows.forEach(row => {
            const rowCat = row.getAttribute('data-category');
            const rowName = (row.getAttribute('data-name') || '').toLowerCase();

            const matchesCat = (selectedCat === 'all' || rowCat === selectedCat);
            const matchesSearch = (searchText === '' || rowName.includes(searchText));

            if (matchesCat && matchesSearch) {
                row.style.display = '';
                visibleRows++;
            } else {
                row.style.display = 'none';
            }
        });

        if (emptyTableFilterMsg) {
            emptyTableFilterMsg.style.display = (tableRows.length > 0 && visibleRows === 0) ? 'block' : 'none';
        }
    }

    if (adminCategoryFilter) {
        adminCategoryFilter.addEventListener('change', filterAdminTable);
    }
    if (adminSearchInput) {
        adminSearchInput.addEventListener('input', filterAdminTable);
    }

    // 7. رسالة تأكيد قبل الحذف
    const deleteForms = document.querySelectorAll('.delete-form');
    deleteForms.forEach(form => {
        form.addEventListener('submit', (e) => {
            const itemName = form.getAttribute('data-item-name') || 'هذا العنصر';
            const confirmed = confirm(`هل أنت متأكد من رغبتك في حذف "${itemName}" نهائياً من القائمة؟`);
            if (!confirmed) {
                e.preventDefault();
            }
        });
    });

    // 8. التحديث السريع لحالة التوفر بضغطة زر (AJAX)
    const statusButtons = document.querySelectorAll('.status-toggle-btn');
    statusButtons.forEach(btn => {
        btn.addEventListener('click', async () => {
            const itemId = btn.getAttribute('data-id');
            btn.disabled = true;

            try {
                const response = await fetch('toggle_status.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        id: itemId,
                        csrf_token: csrfToken
                    })
                });

                const result = await response.json();
                if (result.success) {
                    btn.textContent = result.newStatus;
                    if (result.newStatus === 'متوفر') {
                        btn.classList.remove('btn-unavail');
                        btn.classList.add('btn-avail');
                    } else {
                        btn.classList.remove('btn-avail');
                        btn.classList.add('btn-unavail');
                    }
                } else {
                    alert(result.message || 'حدث خطأ أثناء تحديث الحالة.');
                }
            } catch (error) {
                alert('تعذر الاتصال بالخادم لتحديث الحالة.');
            } finally {
                btn.disabled = false;
            }
        });
    });
});