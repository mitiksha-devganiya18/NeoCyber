<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Notifications | NeoCyber Admin</title>

    <link rel="stylesheet"
          href="notification.css">

    <link rel="preconnect"
          href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Rajdhani:wght@500;600;700&display=swap"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css">

</head>


<body>

<div class="notification-page">


    <!-- =====================================================
         HEADER
    ====================================================== -->

    <div class="notification-header">

        <div>

            <div class="notification-label">

                <i class="fa-solid fa-bell"></i>

                ADMIN NOTIFICATIONS

            </div>

            <h1>
                Notifications
            </h1>

            <p>
                View notification requests from NeoCyber customers.
            </p>

        </div>


        <a href="admin_dashboard.php"
           class="back-btn">

            <i class="fa-solid fa-arrow-left"></i>

            Back to Dashboard

        </a>

    </div>


    <!-- =====================================================
         STATS
    ====================================================== -->

    <div class="notification-stats">

        <div class="stat-card">

            <div class="stat-icon">
                <i class="fa-solid fa-bell"></i>
            </div>

            <div>

                <span>
                    Total Notifications
                </span>

                <strong id="totalNotifications">
                    0
                </strong>

            </div>

        </div>


        <div class="stat-card">

            <div class="stat-icon unread-icon">
                <i class="fa-solid fa-envelope"></i>
            </div>

            <div>

                <span>
                    Unread
                </span>

                <strong id="unreadNotifications">
                    0
                </strong>

            </div>

        </div>


        <div class="stat-card">

            <div class="stat-icon">
                <i class="fa-solid fa-desktop"></i>
            </div>

            <div>

                <span>
                    Computer Requests
                </span>

                <strong id="computerRequests">
                    0
                </strong>

            </div>

        </div>

    </div>


    <!-- =====================================================
         NOTIFICATION LIST
    ====================================================== -->

    <div class="notification-box">

        <div class="notification-box-header">

            <div>

                <h2>
                    Notification History
                </h2>

                <p>
                    Latest customer notification requests
                </p>

            </div>


            <button
                type="button"
                class="refresh-btn"
                onclick="loadNotifications()">

                <i class="fa-solid fa-rotate"></i>

                Refresh

            </button>

        </div>


        <div id="notificationList"
             class="notification-list">

            <div class="loading">

                <i class="fa-solid fa-spinner fa-spin"></i>

                Loading notifications...

            </div>

        </div>

    </div>

</div>


<script>

/* =========================================================
   LOAD NOTIFICATIONS
========================================================= */

async function loadNotifications() {

    const list =
        document.getElementById("notificationList");

    try {

        const response =
            await fetch(
                "notification_api.php?_=" +
                Date.now(),
                {
                    cache: "no-store"
                }
            );


        if (!response.ok) {

            throw new Error(
                "HTTP " + response.status
            );

        }


        const data =
            await response.json();


        if (!data.success) {

            throw new Error(
                data.message ||
                "Unable to load notifications"
            );

        }


        /* =========================================
           STATISTICS
        ========================================= */

        document.getElementById(
            "totalNotifications"
        ).textContent =
            data.total_notifications;


        document.getElementById(
            "unreadNotifications"
        ).textContent =
            data.unread_count;


        document.getElementById(
            "computerRequests"
        ).textContent =
            data.notifications.length;


        /* =========================================
           EMPTY
        ========================================= */

        if (
            !data.notifications ||
            data.notifications.length === 0
        ) {

            list.innerHTML = `

                <div class="empty-notifications">

                    <i class="fa-regular fa-bell-slash"></i>

                    <h3>
                        No Notifications
                    </h3>

                    <p>
                        There are no customer notification requests yet.
                    </p>

                </div>

            `;

            return;
        }


        /* =========================================
           BUILD NOTIFICATIONS
        ========================================= */

        list.innerHTML = "";


        data.notifications.forEach(
            function(notification) {

                const item =
                    document.createElement("div");


                item.className =
                    "notification-item " +
                    (
                        notification.is_read == 0
                            ? "unread"
                            : ""
                    );


                item.innerHTML = `

                    <div class="notification-item-icon">

                        <i class="fa-solid fa-desktop"></i>

                    </div>


                    <div class="notification-content">

                        <div class="notification-top">

                            <h3>
                                ${escapeHTML(
                                    notification.computer_name
                                )}
                            </h3>

                            ${
                                notification.is_read == 0
                                ?
                                `<span class="new-badge">
                                    NEW
                                </span>`
                                :
                                ""
                            }

                        </div>


                        <p class="notification-message">

                            ${escapeHTML(
                                notification.message
                            )}

                        </p>


                        <div class="notification-details">

                            <span>

                                <i class="fa-solid fa-user"></i>

                                ${escapeHTML(
                                    notification.username
                                )}

                            </span>


                            ${
                                notification.booking_number
                                ?
                                `
                                <span>

                                    <i class="fa-solid fa-ticket"></i>

                                    ${escapeHTML(
                                        notification.booking_number
                                    )}

                                </span>
                                `
                                :
                                ""
                            }


                            <span>

                                <i class="fa-regular fa-clock"></i>

                                ${formatDate(
                                    notification.created_at
                                )}

                            </span>

                        </div>

                    </div>

                `;


                list.appendChild(item);

            }
        );


    } catch (error) {

        console.error(error);

        list.innerHTML = `

            <div class="error-notifications">

                <i class="fa-solid fa-triangle-exclamation"></i>

                <h3>
                    Unable to load notifications
                </h3>

                <p>
                    ${escapeHTML(error.message)}
                </p>

                <button
                    onclick="loadNotifications()">

                    Try Again

                </button>

            </div>

        `;

    }

}


/* =========================================================
   ESCAPE HTML
========================================================= */

function escapeHTML(value) {

    if (value === null || value === undefined) {

        return "";

    }

    return String(value)
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");

}


/* =========================================================
   DATE FORMAT
========================================================= */

function formatDate(dateString) {

    if (!dateString) {

        return "";

    }

    const date =
        new Date(
            dateString.replace(" ", "T")
        );


    if (isNaN(date.getTime())) {

        return dateString;

    }


    return date.toLocaleString(
        "en-IN",
        {
            day: "2-digit",
            month: "short",
            year: "numeric",
            hour: "2-digit",
            minute: "2-digit"
        }
    );

}


/* =========================================================
   FIRST LOAD
========================================================= */

loadNotifications();


/* =========================================================
   AUTO REFRESH
========================================================= */

setInterval(
    loadNotifications,
    5000
);

</script>

</body>

</html>