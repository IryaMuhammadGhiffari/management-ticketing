import './bootstrap';
import '../css/app.css';
import React from 'react';
import { createRoot } from 'react-dom/client';
import DashboardApp from './dashboard/DashboardApp';

const el = document.getElementById('dashboard-root');
if (el) {
  const data = window.__DASHBOARD__ || {};
  createRoot(el).render(<React.StrictMode><DashboardApp initial={data} /></React.StrictMode>);
}
