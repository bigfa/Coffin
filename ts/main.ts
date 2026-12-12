import { CoffinMenu } from './modules/menu';
import { CoffinAction } from './modules/action';
import { CoffinComment } from './modules/comment';
import { CoffinScroll } from './modules/scroll';

const init = () => {
    new CoffinMenu();
    new CoffinAction();
    new CoffinComment();
    new CoffinScroll();
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
} else {
    init();
}
