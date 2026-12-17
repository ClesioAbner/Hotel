import { initCarousels } from './components/carousel';
import { initHeroParallax, initHeroTitle } from './components/hero';
import { initSlideshows } from './components/slideshow';
import { initTabs } from './components/tabs';
import { initTimeline } from './components/timeline';
import { initHeader } from './layout/header';
import { initLanguageSwitcher } from './layout/language-switcher';
import { initMenu } from './layout/menu';

// Cada função procura o seu elemento na página e não faz nada se ele não existir.
initHeader();
initMenu();
initLanguageSwitcher();
initHeroTitle();
initHeroParallax();
initCarousels();
initSlideshows();
initTimeline();
initTabs();
