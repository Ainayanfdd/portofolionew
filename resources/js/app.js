import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    const root = document.querySelector('[data-lanyard]');

    if (!root) {
        return;
    }

    const movingPart = root.querySelector('[data-lanyard-moving]');
    const leftStrap = root.querySelector('[data-strap-left]');
    const rightStrap = root.querySelector('[data-strap-right]');
    const leftHighlight = root.querySelector('[data-highlight-left]');
    const rightHighlight = root.querySelector('[data-highlight-right]');
    const leftStitch = root.querySelector('[data-stitch-left]');
    const rightStitch = root.querySelector('[data-stitch-right]');

    if (
        !movingPart ||
        !leftStrap ||
        !rightStrap ||
        !leftHighlight ||
        !rightHighlight ||
        !leftStitch ||
        !rightStitch
    ) {
        return;
    }

    const state = {
        x: 0,
        y: 0,
        velocityX: 0,
        velocityY: 0,
        dragging: false,
        pointerId: null,
        startPointerX: 0,
        startPointerY: 0,
        startObjectX: 0,
        startObjectY: 0,
        previousPointerX: 0,
        previousPointerY: 0,
        previousTime: performance.now(),
        animationFrame: null,
    };

    const settings = {
        maxX: 145,
        minY: -70,
        maxY: 145,
        spring: 0.045,
        damping: 0.84,
    };

    const clamp = (value, min, max) => {
        return Math.min(Math.max(value, min), max);
    };

    const getGeometry = () => {
        const width = root.clientWidth;

        return {
            anchorX: width / 2,
            anchorY: 26,
            movingTop: 220,
            leftEndOffset: -34,
            rightEndOffset: 34,
        };
    };

    const createLeftPath = (geometry, x, y) => {
        const startX = geometry.anchorX - 7;
        const startY = geometry.anchorY;

        const endX =
            geometry.anchorX +
            geometry.leftEndOffset +
            x;

        const endY =
            geometry.movingTop +
            y +
            10;

        const controlOneX =
            geometry.anchorX -
            90 +
            x * 0.12;

        const controlOneY = 72;

        const controlTwoX =
            endX -
            65 -
            x * 0.08;

        const controlTwoY =
            endY -
            82;

        return `
            M ${startX} ${startY}
            C ${controlOneX} ${controlOneY},
              ${controlTwoX} ${controlTwoY},
              ${endX} ${endY}
        `;
    };

    const createRightPath = (geometry, x, y) => {
        const startX = geometry.anchorX + 7;
        const startY = geometry.anchorY;

        const endX =
            geometry.anchorX +
            geometry.rightEndOffset +
            x;

        const endY =
            geometry.movingTop +
            y +
            10;

        const controlOneX =
            geometry.anchorX +
            90 +
            x * 0.12;

        const controlOneY = 72;

        const controlTwoX =
            endX +
            65 -
            x * 0.08;

        const controlTwoY =
            endY -
            82;

        return `
            M ${startX} ${startY}
            C ${controlOneX} ${controlOneY},
              ${controlTwoX} ${controlTwoY},
              ${endX} ${endY}
        `;
    };

    const render = () => {
        const geometry = getGeometry();

        const leftPath = createLeftPath(
            geometry,
            state.x,
            state.y
        );

        const rightPath = createRightPath(
            geometry,
            state.x,
            state.y
        );

        leftStrap.setAttribute('d', leftPath);
        rightStrap.setAttribute('d', rightPath);

        leftHighlight.setAttribute('d', leftPath);
        rightHighlight.setAttribute('d', rightPath);

        leftStitch.setAttribute('d', leftPath);
        rightStitch.setAttribute('d', rightPath);

        const rotation = clamp(
            state.x * 0.075 + state.velocityX * 0.8,
            -18,
            18
        );

        const rotateY = clamp(
            state.x * 0.04,
            -7,
            7
        );

        movingPart.style.transform = `
            translateX(-50%)
            translate3d(${state.x}px, ${state.y}px, 0)
            rotate(${rotation}deg)
            rotateY(${rotateY}deg)
        `;
    };

    const stopAnimation = () => {
        if (state.animationFrame !== null) {
            cancelAnimationFrame(state.animationFrame);
            state.animationFrame = null;
        }
    };

    const animateSpring = () => {
        if (state.dragging) {
            state.animationFrame = null;
            return;
        }

        state.velocityX += -state.x * settings.spring;
        state.velocityY += -state.y * settings.spring;

        state.velocityX *= settings.damping;
        state.velocityY *= settings.damping;

        state.x += state.velocityX;
        state.y += state.velocityY;

        render();

        const isAlmostStopped =
            Math.abs(state.x) < 0.05 &&
            Math.abs(state.y) < 0.05 &&
            Math.abs(state.velocityX) < 0.05 &&
            Math.abs(state.velocityY) < 0.05;

        if (isAlmostStopped) {
            state.x = 0;
            state.y = 0;
            state.velocityX = 0;
            state.velocityY = 0;

            render();

            state.animationFrame = null;
            return;
        }

        state.animationFrame =
            requestAnimationFrame(animateSpring);
    };

    const startSpringAnimation = () => {
        stopAnimation();

        state.animationFrame =
            requestAnimationFrame(animateSpring);
    };

    movingPart.addEventListener('pointerdown', (event) => {
        event.preventDefault();

        stopAnimation();

        state.dragging = true;
        state.pointerId = event.pointerId;

        state.startPointerX = event.clientX;
        state.startPointerY = event.clientY;

        state.startObjectX = state.x;
        state.startObjectY = state.y;

        state.previousPointerX = event.clientX;
        state.previousPointerY = event.clientY;
        state.previousTime = performance.now();

        movingPart.setPointerCapture(event.pointerId);

        movingPart.classList.remove('cursor-grab');
        movingPart.classList.add('cursor-grabbing');
    });

    movingPart.addEventListener('pointermove', (event) => {
        if (
            !state.dragging ||
            event.pointerId !== state.pointerId
        ) {
            return;
        }

        event.preventDefault();

        const deltaX =
            event.clientX -
            state.startPointerX;

        const deltaY =
            event.clientY -
            state.startPointerY;

        state.x = clamp(
            state.startObjectX + deltaX,
            -settings.maxX,
            settings.maxX
        );

        state.y = clamp(
            state.startObjectY + deltaY,
            settings.minY,
            settings.maxY
        );

        const currentTime = performance.now();
        const elapsed = Math.max(
            currentTime - state.previousTime,
            16
        );

        state.velocityX =
            ((event.clientX - state.previousPointerX) /
                elapsed) *
            16;

        state.velocityY =
            ((event.clientY - state.previousPointerY) /
                elapsed) *
            16;

        state.previousPointerX = event.clientX;
        state.previousPointerY = event.clientY;
        state.previousTime = currentTime;

        render();
    });

    const releaseCard = (event) => {
        if (
            !state.dragging ||
            event.pointerId !== state.pointerId
        ) {
            return;
        }

        state.dragging = false;

        if (
            movingPart.hasPointerCapture(event.pointerId)
        ) {
            movingPart.releasePointerCapture(
                event.pointerId
            );
        }

        state.pointerId = null;

        movingPart.classList.remove('cursor-grabbing');
        movingPart.classList.add('cursor-grab');

        startSpringAnimation();
    };

    movingPart.addEventListener(
        'pointerup',
        releaseCard
    );

    movingPart.addEventListener(
        'pointercancel',
        releaseCard
    );

    window.addEventListener('resize', render);

    render();
});