

ReactDOM.render(<App />, document.getElementById('app'));
import React from "react";
import ReactDOM from "react-dom";

import TodaysRates from './TodaysRates.jsx';
if (document.getElementById("todays-rates")) {
    ReactDOM.render(<TodaysRates />, document.getElementById("todays-rates"));
}
