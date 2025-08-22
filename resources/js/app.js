import './bootstrap';
import 'bootstrap/dist/css/bootstrap.min.css';
import 'bootstrap';

import Chart from 'chart.js/auto';
window.Chart = Chart;
import Alpine from 'alpinejs';
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {},
  },
  plugins: [],
};


window.Alpine = Alpine;

Alpine.start();
