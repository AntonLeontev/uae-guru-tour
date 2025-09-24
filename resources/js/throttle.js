export default function throttle(func, wait) {
    let lastTime = 0;
    let timeoutId = null;
    let lastArgs = null;
    return (...args) => {
        const now = Date.now();
        const remaining = wait - (now - lastTime);
        lastArgs = args;
        if (remaining <= 0) {
            if (timeoutId) {
                clearTimeout(timeoutId);
                timeoutId = null;
            }
            lastTime = now;
            func(...lastArgs);
            lastArgs = null;
        } else if (!timeoutId) {
            timeoutId = setTimeout(() => {
                lastTime = Date.now();
                timeoutId = null;
                func(...lastArgs);
                lastArgs = null;
            }, remaining);
        }
    };
}
