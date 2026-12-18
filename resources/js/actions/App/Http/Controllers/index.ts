import PrivacyController from './PrivacyController';
import ConsentController from './ConsentController';
import BerandaController from './BerandaController';
import AssessmentController from './AssessmentController';
import BelajarController from './BelajarController';
import GameController from './GameController';
import TtsController from './TtsController';
import HasilController from './HasilController';
import ProfileController from './ProfileController';
import Guru from './Guru';
import Admin from './Admin';
const Controllers = {
    PrivacyController: Object.assign(PrivacyController, PrivacyController),
    ConsentController: Object.assign(ConsentController, ConsentController),
    BerandaController: Object.assign(BerandaController, BerandaController),
    AssessmentController: Object.assign(
        AssessmentController,
        AssessmentController,
    ),
    BelajarController: Object.assign(BelajarController, BelajarController),
    GameController: Object.assign(GameController, GameController),
    TtsController: Object.assign(TtsController, TtsController),
    HasilController: Object.assign(HasilController, HasilController),
    ProfileController: Object.assign(ProfileController, ProfileController),
    Guru: Object.assign(Guru, Guru),
    Admin: Object.assign(Admin, Admin),
};

export default Controllers;
