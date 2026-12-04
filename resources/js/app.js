import './bootstrap';
import { createIcons, Sun, Moon, Plus, X, User, Image, Camera, Download, Printer } from 'lucide';

const icons = { Sun, Moon, Plus, X, User, Image, Camera, Download, Printer };
window.egzyCreateIcons = () => createIcons({ icons });
import './dashboard';
createIcons({ icons });
