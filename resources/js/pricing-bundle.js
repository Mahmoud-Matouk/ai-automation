import { PricingBasic } from "./components/blocks/pricing/demo.tsx";
import React from "react";
import ReactDOM from "react-dom/client";

document.addEventListener("DOMContentLoaded", () => {
    const rootElement = document.getElementById("pricing-root");
    if (rootElement) {
        const root = ReactDOM.createRoot(rootElement);
        root.render(React.createElement(PricingBasic));
    }
});
