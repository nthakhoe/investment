/*
==================================================
INVEXORITE DASHBOARD
==================================================
*/

document.addEventListener("DOMContentLoaded", () => {

    initialiseCounters();

    initialiseEggAnimations();

    initialiseReferral();

    initialiseNotificationDrawer();

    initialiseHenCards();

    initialiseQuickActions();

    initialiseScrollReveal();

    initialiseTrayAnimations();

    initialiseMobileNavigation();

});


/*==================================================
COUNTERS
==================================================*/

function initialiseCounters() {

    document.querySelectorAll(
        '.wallet-card h2, .dashboard-stat h2'
    ).forEach(el => {

        const text = el.innerText;

        const number = parseFloat(
            text.replace(/[^\d.]/g,'')
        );

        if(isNaN(number)) return;

        animateValue(el,0,number,1200,text);

    });

}


function animateValue(element,start,end,duration,original){

    let startTime=null;

    function update(time){

        if(!startTime)
            startTime=time;

        const progress=Math.min(
            (time-startTime)/duration,
            1
        );

        const value=start+(end-start)*progress;

        if(original.includes("M")){

            element.innerText=
                "M"+value.toLocaleString(
                    undefined,
                    {
                        minimumFractionDigits:2,
                        maximumFractionDigits:2
                    }
                );

        }else{

            element.innerText=
                Math.floor(value);

        }

        if(progress<1){

            requestAnimationFrame(update);

        }

    }

    requestAnimationFrame(update);

}


/*==================================================
FLOATING EGGS
==================================================*/

function initialiseEggAnimations(){

    document.querySelectorAll('.floating-egg')
        .forEach((egg,index)=>{

            egg.style.animationDelay=
                `${index*2}s`;

        });

}


/*==================================================
TRAY PROGRESS
==================================================*/

function initialiseTrayAnimations(){

    document.querySelectorAll(
        '.tray-fill'
    ).forEach(bar=>{

        const width=bar.style.width;

        bar.style.width='0%';

        setTimeout(()=>{

            bar.style.width=width;

        },300);

    });

}


/*==================================================
HEN CARDS
==================================================*/

function initialiseHenCards(){

    document.querySelectorAll('.hen-card')
        .forEach(card=>{

            card.addEventListener(
                'mouseenter',
                ()=>{

                    card.classList.add(
                        'active'
                    );

                }
            );

            card.addEventListener(
                'mouseleave',
                ()=>{

                    card.classList.remove(
                        'active'
                    );

                }
            );

        });

}


/*==================================================
COPY REFERRAL LINK
==================================================*/

function initialiseReferral(){

    const button=document.querySelector(
        '.referral-link button'
    );

    if(!button) return;

    button.addEventListener(
        'click',
        ()=>{

            const input=document.querySelector(
                '.referral-link input'
            );

            navigator.clipboard.writeText(
                input.value
            );

            button.innerHTML="Copied ✓";

            showToast(
                "Referral link copied."
            );

            setTimeout(()=>{

                button.innerHTML=
                    "Copy Link";

            },2000);

        }
    );

}


/*==================================================
NOTIFICATION DRAWER
==================================================*/

function initialiseNotificationDrawer(){

    const drawer=document.querySelector(
        '.notification-drawer'
    );

    if(!drawer) return;

    const trigger=document.querySelector(
        '.notification-trigger'
    );

    if(trigger){

        trigger.addEventListener(
            'click',
            ()=>{

                drawer.classList.toggle(
                    'active'
                );

            }
        );

    }

}


/*==================================================
QUICK ACTIONS
==================================================*/

function initialiseQuickActions(){

    document.querySelectorAll(
        '.action-card'
    ).forEach(card=>{

        card.addEventListener(
            'mouseenter',
            ()=>{

                card.style.transform=
                    'translateY(-8px)';

            }
        );

        card.addEventListener(
            'mouseleave',
            ()=>{

                card.style.transform='';

            }
        );

    });

}


/*==================================================
SCROLL REVEAL
==================================================*/

function initialiseScrollReveal(){

    const observer=
        new IntersectionObserver(entries=>{

            entries.forEach(entry=>{

                if(entry.isIntersecting){

                    entry.target.classList.add(
                        'visible'
                    );

                }

            });

        },{
            threshold:.15
        });

    document.querySelectorAll(
        '.dashboard-section'
    ).forEach(section=>{

        observer.observe(section);

    });

}


/*==================================================
BOTTOM NAVIGATION
==================================================*/

function initialiseMobileNavigation(){

    document.querySelectorAll(
        '.mobile-nav a'
    ).forEach(item=>{

        item.addEventListener(
            'click',
            ()=>{

                document.querySelectorAll(
                    '.mobile-nav a'
                ).forEach(nav=>{

                    nav.classList.remove(
                        'active'
                    );

                });

                item.classList.add(
                    'active'
                );

            }
        );

    });

}


/*==================================================
TOAST
==================================================*/

function showToast(message){

    let toast=document.createElement(
        'div'
    );

    toast.className='toast';

    toast.innerHTML=message;

    document.body.appendChild(
        toast
    );

    setTimeout(()=>{

        toast.classList.add(
            'show'
        );

    },100);

    setTimeout(()=>{

        toast.classList.remove(
            'show'
        );

        setTimeout(()=>{

            toast.remove();

        },300);

    },2500);

}

/*==================================================
BUY HEN BUTTONS
==================================================*/

function initialiseBuyButtons() {

    document.querySelectorAll(".btn-buy-hen")
        .forEach(button => {

            button.addEventListener("click", function () {

                this.disabled = true;

                this.classList.add("loading");

                const text = this.innerHTML;

                this.innerHTML = "Processing...";

                setTimeout(() => {

                    this.disabled = false;

                    this.classList.remove("loading");

                    this.innerHTML = text;

                }, 1500);

            });

        });

}


/*==================================================
ACTION CARDS
==================================================*/

function initialiseActionCards() {

    document.querySelectorAll(".action-card")
        .forEach(card => {

            card.addEventListener("mouseenter", () => {

                card.style.transform =
                    "translateY(-6px)";

            });

            card.addEventListener("mouseleave", () => {

                card.style.transform = "";

            });

        });

}


/*==================================================
WALLET CARD
==================================================*/

function initialiseWallet() {

    const wallet = document.querySelector(".wallet-main");

    if (!wallet) return;

    wallet.addEventListener("mouseenter", () => {

        wallet.style.transform =
            "scale(1.02)";

    });

    wallet.addEventListener("mouseleave", () => {

        wallet.style.transform =
            "scale(1)";

    });

}

/*==================================================
CHARTS
==================================================*/

function initialiseCharts() {

    const canvas =
        document.getElementById("weeklyEggChart");

    if (!canvas) return;

    new Chart(canvas, {

        type: "line",

        data: {

            labels: [

                "Mon",
                "Tue",
                "Wed",
                "Thu",
                "Fri",
                "Sat",
                "Sun"

            ],

            datasets: [{

                label: "Eggs",

                data: [

                    10,
                    12,
                    14,
                    16,
                    18,
                    21,
                    24

                ],

                borderColor: "#2E7D32",

                backgroundColor:
                    "rgba(46,125,50,.15)",

                fill: true,

                tension: .4

            }]

        },

        options: {

            responsive: true,

            plugins: {

                legend: {

                    display: false

                }

            }

        }

    });

}

/*==================================================
NOTIFICATIONS
==================================================*/

function initialiseNotificationDrawer() {

    const drawer =
        document.querySelector(".notification-drawer");

    if (!drawer) return;

    document.addEventListener("keydown", e => {

        if (e.key === "Escape")

            drawer.classList.remove("active");

    });

}

/*==================================================
TOASTS
==================================================*/

function toast(message) {

    const toast =
        document.createElement("div");

    toast.className = "toast";

    toast.innerHTML = message;

    document.body.appendChild(toast);

    requestAnimationFrame(() => {

        toast.classList.add("show");

    });

    setTimeout(() => {

        toast.classList.remove("show");

        setTimeout(() => {

            toast.remove();

        }, 400);

    }, 2500);

}

/*==================================================
HELPERS
==================================================*/

const formatMoney = amount => {

    return "M" +

        Number(amount).toLocaleString(

            undefined,

            {

                minimumFractionDigits: 2,

                maximumFractionDigits: 2

            }

        );

};

document.addEventListener("DOMContentLoaded", () => {

    initialiseCounters();

    initialiseEggAnimations();

    initialiseTrayAnimations();

    initialiseHenCards();

    initialiseReferral();

    initialiseWallet();

    initialiseActionCards();

    initialiseBuyButtons();

    initialiseCharts();

    initialiseNotificationDrawer();

    initialiseMobileNavigation();

    initialiseScrollReveal();

});

