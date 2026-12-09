let savedIds = [];

function paintHeart(button, isSaved) {
    if (isSaved) {
        button.innerHTML = '<i class="bi bi-heart-fill"></i>';
        button.style.color = 'red';
        return;
    }
    button.innerHTML = '<i class="bi bi-heart"></i>';
    button.style.color = '';
}

function toggleWishlist(productId, updateButtonVisual) {
    const alreadySaved = savedIds.includes(productId);
    const endpoint = alreadySaved
        ? '../wishlist_reviews/wishlist/removeWishlist.php'
        : '../wishlist_reviews/wishlist/addWishlist.php';

    fetch(endpoint, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: 'product_id=' + productId
    })
    .then(res => res.json())
    .then(response => {
        if (response.error) {
            alert(response.error);
            return;
        }
        if (alreadySaved) {
            savedIds = savedIds.filter(id => id !== productId);
        } else {
            savedIds.push(productId);
        }
        updateButtonVisual(!alreadySaved);
    })
    .catch(err => {
        console.error('Fetch error:', err);
    });
}

function setupHeart(button) {
    const productId = Number(button.getAttribute('data-product-id'));
    if (!productId) return;

    paintHeart(button, savedIds.includes(productId));

    button.addEventListener('click', function (e) {
        e.preventDefault();
        toggleWishlist(productId, function (nowSaved) {
            paintHeart(button, nowSaved);
        });
    });
}

fetch('../wishlist_reviews/wishlist/viewWishlist.php')
    .then(res => res.json())
    .then(response => {
        if (!response.error && Array.isArray(response.wishlist)) {
            response.wishlist.forEach(item => savedIds.push(Number(item.product_id)));
        }
    })
    .catch(err => console.error('Failed to load wishlist:', err))
    .finally(() => {
        document.querySelectorAll('.wish-btn').forEach(btn => setupHeart(btn));
    });