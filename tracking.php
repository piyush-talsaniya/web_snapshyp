<?php
$page_title = "Tracking Information | Snapshpy";
include 'includes/header.php';
?>
<style>
    .tracking-result-section {
        background-color: #f4f7f6;
        padding: 80px 0 !important;
    }

    .info-card {
        background: #ffffff;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        padding: 30px;
        border: 1px solid #edf2f7;

    }

    .info-card h4 {
        font-size: 20px;
        font-weight: 700;
        color: #2d3748;
        margin-bottom: 30px;
        padding-bottom: 15px;
        border-bottom: 2px solid #3182ce;
        display: inline-block;
    }

    .info-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .info-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .info-item:last-child {
        border-bottom: none;
    }

    .info-label {
        color: #718096;
        font-size: 14px;
        display: flex;
        align-items: center;
        font-weight: 500;
    }

    .info-label i {
        margin-right: 12px;
        width: 24px;
        height: 24px;
        background: #ebf8ff;
        color: #3182ce;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
    }

    .info-value {
        font-weight: 600;
        color: #2d3748;
        font-size: 15px;
    }

    .timeline-card {
        background: #ffffff;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        padding: 30px;
        border: 1px solid #edf2f7;
    }

    .timeline-card h4 {
        font-size: 20px;
        font-weight: 700;
        color: #2d3748;
        margin-bottom: 40px;
    }

    .timeline {
        position: relative;
        padding-left: 20px;
    }

    .timeline::before {
        content: '';
        position: absolute;
        left: 35px;
        top: 10px;
        bottom: 10px;
        width: 2px;
        background: #e2e8f0;
    }

    .timeline-item {
        position: relative;
        display: flex;
        padding-bottom: 40px;
    }

    .timeline-marker {
        position: absolute;
        left: 0;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #3182ce;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 2;
        box-shadow: 0 0 0 5px rgba(49, 130, 206, 0.1);
        transition: all 0.3s ease;
    }

    .timeline-item:hover .timeline-marker {
        transform: scale(1.1);
        box-shadow: 0 0 0 8px rgba(49, 130, 206, 0.15);
    }

    .timeline-marker i {
        font-size: 14px;
    }

    .timeline-content {
        flex: 1;
        margin-left: 55px;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
    }

    .activity-details h5 {
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 6px;
        color: #2d3748;
    }

    .activity-details p {
        font-size: 14px;
        color: #718096;
        margin-bottom: 4px;
        line-height: 1.5;
    }

    .activity-details .location {
        font-weight: 600;
        color: #4a5568;
        display: block;
        margin-bottom: 4px;
    }

    .timeline-time {
        font-size: 13px;
        color: #a0aec0;
        font-weight: 500;
        text-align: right;
        min-width: 150px;
        margin-top: 2px;
    }

    .badge-status {
        font-weight: 600;
        font-size: 12px;
        padding: 4px 12px;
        border-radius: 50px;
        text-transform: uppercase;
    }

    @media (max-width: 1200px) {
        .info-card {
            margin-bottom: 30px;
        }
    }

    @media (max-width: 600px) {
        .timeline-content {
            flex-direction: column;
        }

        .timeline-time {
            text-align: left;
            margin-top: 10px;
        }

        /*.timeline::before {
                left: 15px;
            }
            .timeline-marker {
                left: -20px;
            }*/
        .timeline-content {
            margin-left: 30px;
        }
    }

    @media (max-width: 576px) {
        .timeline-card {
            padding: 16px;
        }

        .timeline-content {
            margin-left: 50px;
        }

        .timeline {
            padding-left: 0;
        }

        .timeline::before {
            left: 15px;
        }

        .activity-details .location {
            font-size: 13px;
        }
    }
</style>
<!--Page Header Start-->
<section class="page-header">
    <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/page-header-bg.jpg);">
    </div>
    <div class="container">
        <div class="page-header__inner">
            <div class="page-header__img-1">
                <img src="assets/images/resources/page-header-img-1.png" alt="">
            </div>
            <div class="page-header__shape-1 float-bob-y">
                <img src="assets/images/shapes/page-header-shape-1.png" alt="">
            </div>
            <h3>Tracking Information</h3>
            <div class="thm-breadcrumb__inner">
                <ul class="thm-breadcrumb list-unstyled">
                    <li><a href="index.php">Home</a></li>
                    <li><span class="fas fa-angle-right"></span></li>
                    <li>Tracking Information</li>
                </ul>
            </div>
        </div>
    </div>
</section>
<!--Tracking Result Start-->
<section class="tracking-result-section" style="padding: 60px 0;">
    <div class="container">
        <div id="tracking_loader" class="text-center" style="display:none;">
            <div class="spinner-border text-primary" role="status">
                <span class="sr-only">Loading...</span>
            </div>
            <p class="mt-2">Fetching tracking details...</p>
        </div>

        <div id="tracking_error" class="alert alert-danger text-center" style="display:none;">
        </div>

        <div id="tracking_success" style="display:none;">
            <div class="row">
                <div class="col-xl-4">
                    <div class="info-card">
                        <h4>Order Information</h4>
                        <ul class="info-list">
                            <li class="info-item">
                                <span class="info-label"><i class="fas fa-list-ol"></i> Order Number :</span>
                                <span class="info-value" id="res_order_id"></span>
                            </li>
                            <li class="info-item" id="courier_wrapper">
                                <span class="info-label"><i class="fas fa-truck"></i> Courier :</span>
                                <span class="info-value" id="res_courier"></span>
                            </li>
                            <li class="info-item">
                                <span class="info-label"><i class="fas fa-barcode"></i> Awb No :</span>
                                <span class="info-value" id="res_awb"></span>
                            </li>
                            <li class="info-item">
                                <span class="info-label"><i class="fas fa-calendar-alt"></i> Expected Delivery
                                    Date :</span>
                                <span class="info-value" id="res_edd"></span>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-xl-8">
                    <div class="timeline-card">
                        <h4>Tracking History</h4>
                        <div class="timeline" id="res_history_timeline">
                            <!-- Timeline items will be injected here via JavaScript -->
                        </div>
                        <div id="no_history_msg" style="display:none;" class="text-center p-5">
                            <i class="fas fa-history fa-3x text-light mb-3"></i>
                            <p class="text-muted">No tracking history available for this shipment yet.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--Tracking Result End-->

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const urlParams = new URLSearchParams(window.location.search);
        const awb = urlParams.get('awb');

        if (!awb) {
            document.getElementById('tracking_error').innerText = 'No AWB number provided.';
            document.getElementById('tracking_error').style.display = 'block';
            return;
        }

        const baseUrl = 'https://ship.Snapshpy.in/api/tracking';
        const loader = document.getElementById('tracking_loader');
        const successDiv = document.getElementById('tracking_success');
        const errorDiv = document.getElementById('tracking_error');

        loader.style.display = 'block';

        fetch(`${baseUrl}?awb=${awb}`)
            .then(response => response.json())
            .then(data => {
                loader.style.display = 'none';
                if (data.status) {
                    const res = data.data;
                    document.getElementById('res_awb').innerText = res.awb_number;
                    document.getElementById('res_order_id').innerText = res.order_prefix || res.order_id;

                    // Courier Name
                    if (res.courier_name) {
                        document.getElementById('res_courier').innerText = res.courier_name;
                        document.getElementById('courier_wrapper').style.display = 'flex';
                    } else {
                        document.getElementById('courier_wrapper').style.display = 'none';
                    }

                    document.getElementById('res_edd').innerText = res.expected_delivery || 'N/A';

                    const timelineContainer = document.getElementById('res_history_timeline');
                    timelineContainer.innerHTML = '';

                    if (res.history && res.history.length > 0) {
                        document.getElementById('no_history_msg').style.display = 'none';
                        res.history.forEach(item => {
                            const activityText = item.activity || item.tag || 'Update';
                            const descriptionText = item.description || item.status || '';
                            console.log(activityText);
                            const activityLower = activityText.toLowerCase();
                            const descriptionLower = descriptionText.toLowerCase();
                            const icon = (activityLower.includes('delivered') || descriptionLower.includes('delivered')) ? 'fa-check-circle' : 'fa-truck';

                            const itemHtml = `
                                        <div class="timeline-item">
                                            <div class="timeline-marker">
                                                <i class="fas ${icon}"></i>
                                            </div>
                                            <div class="timeline-content">
                                                <div class="activity-details">
                                                    <h5>Activity : ${activityLower}</h5>
                                                    <span class="location">${item.location || ''}</span>
                                                    <p>${descriptionText}</p>
                                                </div>
                                                <div class="timeline-time">
                                                    ${item.date}
                                                </div>
                                            </div>
                                        </div>`;
                            timelineContainer.insertAdjacentHTML('beforeend', itemHtml);
                        });
                    } else {
                        document.getElementById('no_history_msg').style.display = 'block';
                    }

                    successDiv.style.display = 'block';
                } else {
                    errorDiv.innerText = data.message || 'Tracking details not found.';
                    errorDiv.style.display = 'block';
                }
            })
            .catch(err => {
                loader.style.display = 'none';
                errorDiv.innerText = 'Unable to fetch tracking data. Please try again later.';
                errorDiv.style.display = 'block';
                console.error('Tracking fetch error:', err);
            });
    });
</script>
<?php include 'includes/footer.php'; ?>