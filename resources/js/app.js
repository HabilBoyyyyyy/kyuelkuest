import { registerSqlPlayground } from "./playground";
import { registerPlaygroundCompanion } from "./playground/schema-visualizer";
import { registerAuthStage } from "./auth-stage";
import { registerLandingMotion } from "./landing-motion";

registerSqlPlayground();
registerPlaygroundCompanion();
registerAuthStage();
registerLandingMotion();
