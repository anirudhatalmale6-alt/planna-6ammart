require('./bootstrap');

import React from 'react';
import ReactDOM from 'react-dom';
import App from './components/App';

// Render React app when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    const rootElement = document.getElementById('react-app');

    if (rootElement) {
        ReactDOM.render(
            <React.StrictMode>
                <App />
            </React.StrictMode>,
            rootElement
        );
    }
});
