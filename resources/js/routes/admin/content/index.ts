import modules from './modules';
import cards from './cards';
import quiz from './quiz';
import instruments from './instruments';
import tts from './tts';
const content = {
    modules: Object.assign(modules, modules),
    cards: Object.assign(cards, cards),
    quiz: Object.assign(quiz, quiz),
    instruments: Object.assign(instruments, instruments),
    tts: Object.assign(tts, tts),
};

export default content;
