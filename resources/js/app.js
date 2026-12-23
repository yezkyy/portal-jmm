import './bootstrap';
import Alpine from 'alpinejs';
import {
    createIcons,
    Globe,
    Fuel,
    Truck,
    FileCheck,
    ArrowUpRight,
    ExternalLink,
    LayoutGrid,
    Search,
    X,
    ShieldCheck,
} from 'lucide';

window.Alpine = Alpine;

document.addEventListener('DOMContentLoaded', () => {
    createIcons({
        icons: {
            Globe,
            Fuel,
            Truck,
            FileCheck,
            ArrowUpRight,
            ExternalLink,
            LayoutGrid,
            Search,
            X,
            ShieldCheck,
        },
    });
});

Alpine.start();
