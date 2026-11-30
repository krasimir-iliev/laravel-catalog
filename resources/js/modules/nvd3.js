// D3 & NVD3
import d3Url from 'd3/d3.js?url';
import nvd3Url from 'nvd3/build/nv.d3.min.js?url';

async function loadScript(src) {
    const script = document.createElement('script');

    script.src = src;
    script.async = false;

    await new Promise(function (resolve, reject) {
        script.onload = resolve;
        script.onerror = reject;

        document.head.appendChild(script);
    });
}

window.nvd3Ready = async function () {
    await loadScript(d3Url);
    await loadScript(nvd3Url);
}();
