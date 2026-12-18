import DashboardController from './DashboardController';
import ParticipantController from './ParticipantController';
import ExportController from './ExportController';
const Guru = {
    DashboardController: Object.assign(
        DashboardController,
        DashboardController,
    ),
    ParticipantController: Object.assign(
        ParticipantController,
        ParticipantController,
    ),
    ExportController: Object.assign(ExportController, ExportController),
};

export default Guru;
