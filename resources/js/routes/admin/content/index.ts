import modules from './modules'
import quiz from './quiz'
import instruments from './instruments'
import tts from './tts'
const content = {
    modules: Object.assign(modules, modules),
quiz: Object.assign(quiz, quiz),
instruments: Object.assign(instruments, instruments),
tts: Object.assign(tts, tts),
}

export default content