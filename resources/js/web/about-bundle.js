import About from "../components/blocks/about/about.tsx";
import React from "react";
import ReactDOM from "react-dom/client";

document.addEventListener("livewire:init", () => {
    const rootElement = document.getElementById("about");
    if (rootElement) {
        const root = ReactDOM.createRoot(rootElement);
        root.render(React.createElement(About));
    }
});
