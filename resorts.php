<?php
include("db/db.php");

// Fetch resorts from DB
$sql = "SELECT * FROM resorts WHERE status='active' AND rank_id BETWEEN 1 AND 9 LIMIT 6";
$result = $conn->query($sql);
$resorts = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $resorts[] = $row;
    }
}

function getDiscountDetails($price, $dummy_price) {
    $discountPercent = rand(10, 50);
    $finalPrice = round($dummy_price - ($dummy_price * $discountPercent / 100));
    $coupon = strtoupper(substr(md5(uniqid()), 0, 6));
    return [
        'discount' => $discountPercent,
        'final_price' => $finalPrice,
        'coupon' => $coupon
    ];
}
?>

<style>
    .resort-slider-container {
        position: relative;
        padding: 20px;
        overflow: hidden;
    }

    .resort-slider {
        display: flex;
        gap: 20px;
        overflow-x: auto;
        scroll-behavior: smooth;
    }

    .resort-card {
        min-width: 280px;
        flex-shrink: 0;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        overflow: hidden;
        transition: transform 0.2s;
    }

    .resort-card:hover {
        transform: scale(1.02);
    }

    .resort-img {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }

    .resort-info {
        padding: 15px;
    }

    .resort-info h3 {
        font-size: 20px;
        margin: 0 0 10px;
    }

    .price-line {
        font-size: 16px;
        margin: 10px 0;
    }

    .original-price {
        text-decoration: line-through;
        color: #888;
        margin-right: 8px;
    }

    .discounted-price {
        color: #d60000;
        font-weight: bold;
    }

    .coupon {
        display: inline-block;
        background: #e6f2ff;
        color: #007bff;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 14px;
        margin: 10px 0;
    }

    .more-info {
        display: inline-block;
        margin-top: 10px;
        padding: 8px 16px;
        background: #007bff;
        color: white;
        border-radius: 6px;
        text-decoration: none;
    }

    .arrow {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        font-size: 30px;
        background: rgba(0,0,0,0.5);
        color: white;
        border: none;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        cursor: pointer;
        z-index: 2;
    }

    .arrow.left { left: 0; }
    .arrow.right { right: 0; }

    /* Modal styles */
    .modal {
        display: none;
        position: fixed;
        z-index: 999;
        left: 0; top: 0;
        width: 100%; height: 100%;
        background: rgba(0,0,0,0.5);
        justify-content: center;
        align-items: center;
    }

    .modal-content {
        background: white;
        padding: 20px;
        border-radius: 10px;
        max-width: 400px;
        width: 90%;
        text-align: center;
        position: relative;
        box-shadow: 0 4px 20px rgba(0,0,0,0.2);
    }

    .modal-content img {
        max-width: 100%;
        height: auto;
        border-radius: 8px;
        margin-bottom: 10px;
    }

    .modal-content .close {
        position: absolute;
        top: 8px; right: 10px;
        font-size: 24px;
        cursor: pointer;
    }
</style>

<div class="resort-slider-container">
    <button class="arrow left" onclick="scrollSlider(-1)">‹</button>

    <div class="resort-slider" id="resortSlider">
        <?php foreach ($resorts as $resort): 
            $deal = getDiscountDetails($resort['price'], $resort['dummy_price']);
        ?>
        <div class="resort-card">
            <img src="<?= str_replace('../../', '', htmlspecialchars($resort['image_url'])) ?>" alt="<?= htmlspecialchars($resort['name']) ?>" class="resort-img">
            <div class="resort-info">
                <h3><?= htmlspecialchars($resort['name']) ?></h3>
                <div class="price-line">
                    <span class="original-price">₹<?= $resort['dummy_price'] ?></span>
                    <span class="discounted-price">₹<?= $deal['final_price'] ?> (<?= $deal['discount'] ?>% off)</span>
                </div>
                <div class="coupon">Use Code: <?= $deal['coupon'] ?></div>
                <a href="#" class="more-info" onclick="openModal('<?= addslashes($resort['name']) ?>', '<?= $deal['coupon'] ?>', '<?= $deal['final_price'] ?>', '<?= str_replace('../../', '', $resort['image_url']) ?>')">More Info</a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <button class="arrow right" onclick="scrollSlider(1)">›</button>
</div>

<!-- Modal -->
<div class="modal" id="resortModal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <img id="modalImg" src="" alt="" />
        <h3 id="modalName"></h3>
        <p><strong>Price:</strong> ₹<span id="modalPrice"></span></p>
        <p><strong>Coupon:</strong> <span id="modalCoupon"></span></p>
    </div>
</div>

<script>
    const slider = document.getElementById("resortSlider");

    function scrollSlider(direction) {
        const cardWidth = slider.querySelector(".resort-card").offsetWidth + 20;
        slider.scrollBy({ left: direction * cardWidth, behavior: 'smooth' });
    }

    function openModal(name, coupon, price, img) {
        document.getElementById("modalName").innerText = name;
        document.getElementById("modalCoupon").innerText = coupon;
        document.getElementById("modalPrice").innerText = price;
        document.getElementById("modalImg").src = img;
        document.getElementById("resortModal").style.display = 'flex';
    }

    function closeModal() {
        document.getElementById("resortModal").style.display = 'none';
    }
</script>
