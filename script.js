document.addEventListener('DOMContentLoaded', function () {
    function getRandomNumber(min, max) {
        return Math.random() * (max - min) + min;
    }

    // Spawn cat
    function createNyanCat() {
        const newCat = document.createElement('img');
        newCat.src = 'images/icegif-519.gif';
        newCat.alt = 'Nyan Cat';
        newCat.classList.add('nyan-cat');

        // randomize height
        const pageHeight = document.documentElement.scrollHeight - newCat.clientHeight;
        const randomTop = getRandomNumber(20, pageHeight - 100);

        newCat.style.top = `${randomTop}px`;
        newCat.style.zIndex = '9999';

        document.body.appendChild(newCat);

        // Start scroll
        scrollNyanCat(newCat);
    }

    // scroll cat
    function scrollNyanCat(catElement) {
        const pageWidth = document.documentElement.clientWidth;
        const catWidth = catElement.clientWidth;
        let position = -catWidth;

        function moveCat() {
            position += 5; // Speed
            catElement.style.left = `${position}px`;

            if (position < pageWidth) {
                requestAnimationFrame(moveCat);
            } else {
                catElement.remove();
                createNyanCat();
            }
        }

        // Start moving
        moveCat();
    }
    createNyanCat();
    let intervalDuration = 2000; // Spawn interval

    setInterval(function () {
        createNyanCat();

        intervalDuration = math.min(200, intervalDuration / 1.1); // Exponential amount spawns
    }, intervalDuration);
});
