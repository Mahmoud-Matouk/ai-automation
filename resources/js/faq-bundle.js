import FAQDemo from "./components/blocks/faqs/FAQDemo.tsx";
import React from "react";
import ReactDOM from "react-dom/client";

document.addEventListener("DOMContentLoaded", () => {
    const rootElement = document.getElementById("faqs");
    if (rootElement) {
        const root = ReactDOM.createRoot(rootElement);
        root.render(React.createElement(FAQDemo));
    }
});
