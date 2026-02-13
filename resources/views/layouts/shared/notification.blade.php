<div class="offcanvas offcanvas-end" tabindex="-1" id="notifications">
    <div class="offcanvas-header py-0">
        <h5 class="offcanvas-title py-3">Notifications</h5>
        <div class="d-flex align-items-center gap-1">
            <button type="button" class="btn btn-light btn-sm btn-icon border-transparent rounded-pill"
                    id="refresh-notifications" title="Refresh notifications" >
                <i class="ph-arrow-clockwise"></i>
            </button>
            <button type="button" class="btn btn-light btn-sm btn-icon border-transparent rounded-pill "
                    id="mark-all-read" title="Mark all as read">
                <i class="ph-checks"></i>
            </button>
            <button type="button" class="btn btn-light btn-sm btn-icon border-transparent rounded-pill"
                    data-bs-dismiss="offcanvas">
                <i class="ph-x"></i>
            </button>
        </div>
    </div>

    <div class="offcanvas-body p-0">
        <div class="list-group list-group-flush" id="notification-list">
            <!-- Notifications will be loaded here -->
            <div class="text-center p-3 text-muted">Loading...</div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const notificationList = document.getElementById('notification-list');
        const markAllReadBtn = document.getElementById('mark-all-read');
        const notificationBell = document.querySelector('[data-bs-target="#notifications"]');
        let refreshButton = document.getElementById('refresh-notifications');

        // handle manual reload of notifications
        refreshButton.addEventListener('click', function() {
            fetchNotifications();
        });

        // Badge element handling
        let badge = notificationBell ? notificationBell.querySelector('.badge') : null;

        if (notificationBell && !badge) {
            // Create badge if it doesn't exist (reusing style from commented out code in topbar)
            badge = document.createElement('span');
            badge.className = 'badge bg-yellow text-black position-absolute top-0 end-0 translate-middle-top zindex-1 rounded-pill mt-1 me-1';
            badge.style.display = 'none';
            notificationBell.appendChild(badge);
        }

        function fetchNotifications() {
            fetch("")
                .then(response => response.json())
                .then(data => {
                    renderNotifications(data);
                    updateBadge(data);
                })
                .catch(error => console.error('Error fetching notifications:', error));
        }

        function renderNotifications(notifications) {
            notificationList.innerHTML = '';

            const hasNotifications = notifications && Object.keys(notifications).length > 0;

            if (!hasNotifications) {
                notificationList.innerHTML = '<div class="text-center p-3 text-muted">No notifications</div>';
                return;
            }

            Object.keys(notifications).forEach(category => {
                // Add Category Header
                const header = document.createElement('div');
                header.className = 'bg-light fw-medium py-2 px-3 text-uppercase small';
                header.textContent = category.replace(/_/g, ' ');
                notificationList.appendChild(header);

                const categoryNotifications = notifications[category];
                const groupContainer = document.createElement('div');
                groupContainer.className = 'p-3';

                categoryNotifications.forEach(n => {
                    const item = document.createElement('div');
                    item.className = 'd-flex align-items-start mb-3';

                    // Format date
                    const date = new Date(n.created_at);
                    const now = new Date();
                    const diffMs = now - date;
                    const diffMins = Math.floor(diffMs / 60000);
                    const diffHrs = Math.floor(diffMs / 3600000);
                    const diffDays = Math.floor(diffMs / 86400000);
                    let timeAgo;
                    if (diffMins < 60) timeAgo = `${diffMins} mins ago`;
                    else if (diffHrs < 24) timeAgo = `${diffHrs} hours ago`;
                    else timeAgo = `${diffDays} days ago`;

                    const actionUrl = n.notification.action_url || '#';
                    const isRead = n.is_read;
                    const authorName = n.notification.author ? `${n.notification.author.fname} ${n.notification.author.lname}` : 'System';

                    // Determine icon/image based on category or type (placeholder logic)
                    let iconHtml = '';
                    const iconClass = n.notification.icon || 'ph-bell';

                    if (n.notification.author && n.notification.author.id) {
                         // Use a default avatar or similar if no image URL is available in the notification object
                         // For now using a placeholder icon style as in the template example
                         iconHtml = `
                            <a href="#" class="status-indicator-container me-3">
                                <div class="w-40px h-40px rounded-pill d-flex align-items-center justify-content-center bg-primary text-white">
                                    ${authorName.charAt(0)}
                                </div>
                                <span class="status-indicator ${isRead ? 'bg-secondary' : 'bg-success'}"></span>
                            </a>
                         `;
                    } else {
                        // System notification icon
                        iconHtml = `
                            <div class="me-3">
                                <div class="bg-warning text-white rounded-pill">
                                    <i class="${iconClass} p-2"></i>
                                </div>
                            </div>
                        `;
                    }

                    item.innerHTML = `
                        ${iconHtml}
                        <div class="flex-fill">
                             <a href="#" class="fw-semibold">${n.notification.title}</a>
                             <span class="text-body">${n.notification.message}</span>

                             <div class="my-2">
                                ${!isRead ? `
                                    <a href="${actionUrl}" class="btn btn-primary btn-sm me-1 view-notification-btn">
                                        View
                                    </a>
                                    <button class="btn btn-light btn-sm mark-read-btn">
                                        Mark as read
                                    </button>
                                ` : `
                                     <a href="${actionUrl}" class="btn btn-light btn-sm view-notification-btn">
                                        View
                                    </a>
                                `}
                             </div>

                             <div class="fs-sm text-muted mt-1">${timeAgo}</div>
                        </div>
                    `;

                    // Add event listener for "Mark as read" button
                    const markReadBtn = item.querySelector('.mark-read-btn');
                    if (markReadBtn) {
                        markReadBtn.addEventListener('click', function(e) {
                            e.preventDefault();
                            markAsRead(n.id, item);
                        });
                    }

                    // Add event listener for "View" button
                    const viewBtn = item.querySelector('.view-notification-btn');
                    if (viewBtn) {
                        viewBtn.addEventListener('click', function(e) {
                            if (!isRead) {
                                e.preventDefault();
                                markAsRead(n.id, item).finally(() => {
                                    if (actionUrl && actionUrl !== '#') {
                                        window.location.href = actionUrl;
                                    }
                                });
                            }
                        });
                    }

                    groupContainer.appendChild(item);
                });
                notificationList.appendChild(groupContainer);
            });
        }

        function updateBadge(notifications) {
            if (!badge) return;

            // Calculate total unread count from grouped notifications
            let unreadCount = 0;
            if (notifications) {
                Object.values(notifications).forEach(group => {
                    unreadCount += group.filter(n => !n.is_read).length;
                });
            }

            if (unreadCount > 0) {
                badge.innerText = unreadCount;
                badge.style.display = 'inline-block';
            } else {
                badge.style.display = 'none';
            }
        }

        function markAsRead(id, element) {
            return fetch(`/notifications/${id}/read`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            }).then(response => response.json()).then((response) => {
                if (element) {
                    element.classList.remove('bg-light');
                    const badgeEl = element.querySelector('.badge');
                    if (badgeEl) badgeEl.remove();
                    const btn = element.querySelector('.mark-read-btn');
                    if (btn) btn.remove();
                }
                // fetchNotifications(); // Refresh to update badge count
                if (response){
                  renderNotifications(response);
                  updateBadge(response);
                }
            });
        }

        if (markAllReadBtn) {
            markAllReadBtn.addEventListener('click', function() {
                fetch('', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    }
                }).then(() => {
                    fetchNotifications();
                });
            });
        }

        if (notificationBell) {
             // Fetch on load
            fetchNotifications();

            // Refresh every 60 seconds
            setInterval(fetchNotifications, 30000);

            // Refresh when offcanvas is opened
            notificationBell.addEventListener('click', fetchNotifications);
        }
    });
</script>
