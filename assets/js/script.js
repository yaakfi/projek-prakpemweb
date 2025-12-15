const canvas = document.getElementById('bgCanvas');
const ctx = canvas.getContext('2d');

let width, height;
let particles = [];
let speedLines = [];
let mouse = { x: 0, y: 0 };

const colors = ['#000000', '#330000', '#ffffff', '#f8e71c'];

// --- PARTICLE SYSTEM ---
class Particle {
    constructor() {
        this.reset();
    }

    reset() {
        this.x = Math.random() * width;
        this.y = height + Math.random() * 200;
        this.size = Math.random() * 15 + 5;
        this.speedY = Math.random() * 1.5 + 0.2;
        this.speedX = (Math.random() - 0.5) * 0.5;
        this.color = colors[Math.floor(Math.random() * colors.length)];
        this.rotation = Math.random() * 360;
        this.rotationSpeed = (Math.random() - 0.5) * 2;

        const rand = Math.random();
        if (rand > 0.7) this.type = 'star';
        else if (rand > 0.4) this.type = 'rect';
        else this.type = 'cross';
    }

    update() {
        this.y -= this.speedY;
        this.x += this.speedX;
        this.rotation += this.rotationSpeed;

        this.x += (mouse.x - width / 2) * 0.00005 * this.size;

        if (this.y < -50) this.reset();
    }

    draw() {
        ctx.save();
        ctx.translate(this.x, this.y);
        ctx.rotate(this.rotation * Math.PI / 180);
        ctx.fillStyle = this.color;

        ctx.shadowColor = 'rgba(0,0,0,0.3)';
        ctx.shadowBlur = 5;
        ctx.shadowOffsetX = 3;
        ctx.shadowOffsetY = 3;

        if (this.type === 'star') {
            this.drawStar(0, 0, 5, this.size, this.size / 2);
        } else if (this.type === 'rect') {
            ctx.transform(1, 0, -0.5, 1, 0, 0);
            ctx.fillRect(-this.size / 2, -this.size / 2, this.size, this.size);
        } else if (this.type === 'cross') {
            ctx.fillRect(-this.size / 2, -2, this.size, 4);
            ctx.fillRect(-2, -this.size / 2, 4, this.size);
        }
        ctx.restore();
    }

    drawStar(cx, cy, spikes, outerRadius, innerRadius) {
        let rot = Math.PI / 2 * 3;
        let x = cx;
        let y = cy;
        let step = Math.PI / spikes;
        ctx.beginPath();
        ctx.moveTo(cx, cy - outerRadius);
        for (let i = 0; i < spikes; i++) {
            x = cx + Math.cos(rot) * outerRadius;
            y = cy + Math.sin(rot) * outerRadius;
            ctx.lineTo(x, y);
            rot += step;
            x = cx + Math.cos(rot) * innerRadius;
            y = cy + Math.sin(rot) * innerRadius;
            ctx.lineTo(x, y);
            rot += step;
        }
        ctx.lineTo(cx, cy - outerRadius);
        ctx.closePath();
        ctx.fill();
    }
}

// --- SPEED LINES ---
class SpeedLine {
    constructor() {
        this.reset();
    }

    reset() {
        this.x = Math.random() * width * 1.5;
        this.y = Math.random() * height;
        this.length = Math.random() * 200 + 50;
        this.width = Math.random() * 2 + 0.5;
        this.speed = Math.random() * 15 + 10;
        this.color = Math.random() > 0.5 ? '#ffffff' : 'rgba(255,255,255,0.2)';
        this.opacity = Math.random() * 0.5 + 0.1;
    }

    update() {
        this.x -= this.speed;
        this.y += this.speed * 0.5;

        if (this.x < -200 || this.y > height + 200) this.reset();
    }

    draw() {
        ctx.save();
        ctx.globalAlpha = this.opacity;
        ctx.strokeStyle = this.color;
        ctx.lineWidth = this.width;
        ctx.beginPath();
        ctx.moveTo(this.x, this.y);
        ctx.lineTo(this.x + 100, this.y - 50);
        ctx.stroke();
        ctx.restore();
    }
}

// --- CITYSCAPE (DIKECILKAN) ---
class Cityscape {
    constructor() {
        this.offset = 0;
    }

    draw() {
        this.offset -= 0.2;
        if (this.offset <= -100) this.offset = 0;

        ctx.save();
        ctx.fillStyle = '#1a0000';
        ctx.beginPath();
        ctx.moveTo(0, height);

        for (let i = 0; i < width + 200; i += 100) {
            // Tinggi dasar dikurangi dari 100 menjadi 50
            let h = 50;

            // Variasi tinggi juga dikurangi
            if ((i / 100) % 3 === 0) h = 90;  // was 150
            if ((i / 100) % 5 === 0) h = 40;  // was 80
            if ((i / 100) % 2 === 0) h = 120; // was 200

            let drawX = i + this.offset;
            ctx.lineTo(drawX, height - h);
            ctx.lineTo(drawX + 80, height - h);
        }

        ctx.lineTo(width, height);
        ctx.fill();
        ctx.restore();
    }
}

const city = new Cityscape();

function init() {
    resize();
    for (let i = 0; i < 50; i++) {
        particles.push(new Particle());
        particles[i].y = Math.random() * height;
    }
    for (let i = 0; i < 15; i++) {
        speedLines.push(new SpeedLine());
    }
    animate();
}

function resize() {
    width = canvas.width = window.innerWidth;
    height = canvas.height = window.innerHeight;
}

function animate() {
    ctx.clearRect(0, 0, width, height);

    ctx.save();
    ctx.strokeStyle = 'rgba(0,0,0,0.1)';
    ctx.lineWidth = 10;
    ctx.beginPath();
    for (let i = -width; i < width * 2; i += 150) {
        ctx.moveTo(i, 0);
        ctx.lineTo(i - height, height);
    }
    ctx.stroke();
    ctx.restore();

    city.draw();

    particles.forEach(p => {
        p.update();
        p.draw();
    });

    speedLines.forEach(l => {
        l.update();
        l.draw();
    });

    requestAnimationFrame(animate);
}


window.addEventListener('resize', resize);
window.addEventListener('mousemove', (e) => {
    mouse.x = e.clientX;
    mouse.y = e.clientY;
});

init();



function toggleAuth() {
    const loginCard = document.getElementById('loginCard');
    const registerCard = document.getElementById('registerCard');

    if (!loginCard || !registerCard) return;

    const isLoginVisible = !loginCard.classList.contains('hidden');
    const currentCard = isLoginVisible ? loginCard : registerCard;
    const nextCard = isLoginVisible ? registerCard : loginCard;

    // Reset classes
    currentCard.classList.remove('anim-in', 'anim-out');
    nextCard.classList.remove('anim-in', 'anim-out');

    // Animate Out
    currentCard.classList.add('anim-out');

    const onAnimationEnd = () => {
        currentCard.classList.add('hidden');
        currentCard.classList.remove('anim-out');
        currentCard.removeEventListener('animationend', onAnimationEnd);

        // Show Next Card
        nextCard.classList.remove('hidden');
        nextCard.classList.add('anim-in');

        const onNextAnimationEnd = () => {
            nextCard.classList.remove('anim-in');
            nextCard.removeEventListener('animationend', onNextAnimationEnd);
        };
        nextCard.addEventListener('animationend', onNextAnimationEnd);
    };

    currentCard.addEventListener('animationend', onAnimationEnd);
}

// --- MODAL FUNCTIONS ---

function openBookingModal(roomId, roomName) {
    const modal = document.getElementById('bookingModal');
    const nameSpan = document.getElementById('modalRoomName');
    const idInput = document.getElementById('modalRoomId');

    if (modal && nameSpan && idInput) {
        modal.classList.remove('hidden');
        nameSpan.textContent = roomName;
        idInput.value = roomId;
        // Reset date
        document.getElementById('bookingDate').value = '';
        document.getElementById('scheduleList').innerHTML = '<p class="loading-text">Select a date to see schedule...</p>';
    }
}

function closeBookingModal() {
    const modal = document.getElementById('bookingModal');
    if (modal) {
        modal.classList.add('hidden');
    }
}

let activePopover = null;

function openFacilitiesModal(roomName, facilities, btnElement) {
    // Close existing popover if any
    if (activePopover) {
        activePopover.remove();
        activePopover = null;
    }

    // Create Popover Element
    const popover = document.createElement('div');
    popover.className = 'facilities-popover';

    let facilitiesHtml = '';
    if (facilities && facilities.length > 0) {
        facilitiesHtml = '<ul>' + facilities.map(f => `<li>${f}</li>`).join('') + '</ul>';
    } else {
        facilitiesHtml = '<p style="color:#ccc; font-style:italic;">No specific facilities.</p>';
    }

    popover.innerHTML = `
        <h2>${roomName}</h2>
        ${facilitiesHtml}
    `;

    document.body.appendChild(popover);

    // Position Popover
    if (btnElement) {
        const rect = btnElement.getBoundingClientRect();
        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        const scrollLeft = window.pageXOffset || document.documentElement.scrollLeft;

        // Position to the right of the button/card
        // We want it to the right of the CARD, so let's find the card parent
        const card = btnElement.closest('.room-card');
        if (card) {
            const cardRect = card.getBoundingClientRect();

            // Check if there is space on the right
            const viewportWidth = window.innerWidth;
            const popoverWidth = 250; // Approximated width from CSS or assumption
            const spaceRight = viewportWidth - cardRect.right;

            popover.style.top = (cardRect.top + scrollTop + 20) + 'px';

            if (spaceRight < popoverWidth) {
                // Not enough space, show on LEFT
                popover.style.left = (cardRect.left + scrollLeft - popoverWidth + 20) + 'px'; // Overlap slightly
                popover.style.transformOrigin = 'right top'; // Animation origin
            } else {
                // Show on RIGHT (Default)
                popover.style.left = (cardRect.right + scrollLeft - 20) + 'px';
                popover.style.transformOrigin = 'left top';
            }
        } else {
            // Fallback
            popover.style.top = (rect.top + scrollTop) + 'px';
            popover.style.left = (rect.right + scrollLeft + 10) + 'px';
        }
    }

    // Trigger animation
    requestAnimationFrame(() => {
        popover.classList.add('active');
    });

    activePopover = popover;

    // Click outside to close
    setTimeout(() => {
        document.addEventListener('click', closePopoverOutside);
    }, 0);
}

function closePopoverOutside(e) {
    if (activePopover && !activePopover.contains(e.target) && !e.target.closest('.btn-facilities')) {
        activePopover.classList.remove('active');
        setTimeout(() => {
            if (activePopover) {
                activePopover.remove();
                activePopover = null;
            }
        }, 200);
        document.removeEventListener('click', closePopoverOutside);
    }
}

function closeFacilitiesModal() {
    // Kept for compatibility if needed, but popover closes on click outside
    if (activePopover) {
        activePopover.remove();
        activePopover = null;
    }
}

function loadSchedule(roomIdParam) {
    const dateInput = document.getElementById('bookingDate');
    const roomIdInput = document.getElementById('modalRoomId'); // For modal (legacy support if needed)
    const list = document.getElementById('scheduleList');

    if (!dateInput || !list) return;

    const date = dateInput.value;
    // Use param if provided, otherwise check hidden input (for modal), otherwise check URL param (for booking page)
    let roomId = roomIdParam;
    if (!roomId && roomIdInput) roomId = roomIdInput.value;
    if (!roomId) {
        const urlParams = new URLSearchParams(window.location.search);
        roomId = urlParams.get('room_id');
    }

    if (date && roomId) {
        list.innerHTML = '<p class="loading-text" style="color:#ccc; text-align:center; font-family: \'Oswald\', sans-serif;">Loading schedule...</p>';

        // Fetch data
        fetch(`includes/booking_actions.php?action=get_schedule&room_id=${roomId}&date=${date}`)
            .then(response => response.json())
            .then(data => {
                list.innerHTML = '';
                if (data.length > 0) {
                    data.forEach((booking, index) => {
                        // Parse Date
                        const dateObj = new Date(booking.booking_date);
                        const day = dateObj.getDate().toString().padStart(2, '0');
                        const month = dateObj.toLocaleString('default', { month: 'short' }).toUpperCase();
                        const year = dateObj.getFullYear();

                        // Format Time (HH:MM)
                        const start = booking.start_time.substring(0, 5);
                        const end = booking.end_time.substring(0, 5);

                        // Featured Class for first item
                        const featuredClass = (index === 0) ? 'p5-featured-item' : '';

                        const itemHtml = `
                        <div class="p5-schedule-item ${featuredClass}">
                            <!-- Date Box -->
                            <div class="p5-date-box">
                                <span class="p5-date-month">${month}</span>
                                <span class="p5-date-day">${day}</span>
                                <span class="p5-date-year">${year}</span>
                            </div>

                            <!-- Content -->
                            <div class="p5-item-content">
                                <div class="p5-time-row">
                                    <svg class="p5-time-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <span class="p5-time-text">${start} - ${end}</span>
                                </div>
                                
                                <h3 class="p5-item-title">${booking.purpose}</h3>
                                <p class="p5-item-desc">
                                    User: ${booking.username}
                                </p>

                                <!-- Arrow Icon -->
                                <div class="p5-arrow-icon">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                                </div>
                            </div>
                        </div>
                        `;
                        list.insertAdjacentHTML('beforeend', itemHtml);
                    });
                } else {
                    list.innerHTML = `
                        <div class="p5-no-schedule">
                            NO UPCOMING SCHEDULES.
                        </div>
                    `;
                }
            })
            .catch(err => {
                console.error(err);
                list.innerHTML = '<p style="color:red; text-align:center;">Error loading schedule.</p>';
            });
    }
}

// Close modals when clicking outside
window.onclick = function (event) {
    const bookingModal = document.getElementById('bookingModal');
    const facilitiesModal = document.getElementById('facilitiesModal');
    if (event.target == bookingModal) {
        closeBookingModal();
    }
    if (event.target == facilitiesModal) {
        closeFacilitiesModal();
    }
}
