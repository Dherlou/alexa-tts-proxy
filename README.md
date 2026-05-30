<p align="center">
  <h3 align="center">Alexa TTS Proxy API</h3>

  <p align="center">
    Proxy api for providing custom endpoints for Alexa TTS use cases.
    <br />
    <br />
    <a href="https://github.com/Dherlou/alexa-tts/issues">Report Bug</a>
    ·
    <a href="https://github.com/Dherlou/alexa-tts/issues">Request Feature</a>
  </p>
</p>



<!-- ABOUT THE PROJECT -->
## About The Project

This app serves as my local Alexa TTS hub.
It takes requests from my internal services, formats them and sends them to a public Alexa TTS service.
As of now (2026), it is wired against [VoiceMonkey](https://voicemonkey.io/) as the effective TTS service.
This way, I have a fixed API that I can link my internal services against, while easily changing the underlying TTS service, if the need arises.

The [scenarios](./alexa-tts/scenarios) provide endpoints that take minimal state change information from different services and format them into full natural language announcements.
The generic [index](./alexa-tts/index.php) endpoint serves as a fallback where text messages just need to be passed through to the external TTS service.



<!-- GETTING STARTED -->
## Getting Started

To get a local copy up and running follow these simple steps.

### Prerequisites
- [Docker](https://www.docker.com/)
- [Git](https://git-scm.com/)
- [VoiceMonkey Account](https://voicemonkey.io/) (free tier is sufficient)

### Installation

Once docker is installed, you must follow these steps:

1. VoiceMonkey Setup
    1. After registering an account, follow the instructions on their website to link your Amazon account / Alexa.
    2. After that, create a speaker in the VoiceMonkey console, i.e. the Alexa device, which should be used for the TTS announcements.
    3. Afterwards, create an inbound webhook:
        - Name: `<choose whatever you like>`
        - Action #1:
          - Type: `Announcement`
          - Device: `<your previously set up speaker>`
          - Speech Text: `{WEBHOOK.<webhook-name>.text}`
        - copy the displayed `Webhook URL`
2. Set up your environment, which will serve this API:
   1. Clone this repository.
    ```sh
    git clone https://github.com/Dherlou/alexa-tts
    ```
   2. Create your `secrets.json`:
      1. Copy the [`secrets.json.template`](./secrets.json.template) to `secrets.json`.
      2. Set the `voice_monkey_webhook_url` property to the previously copied webhook URL.
      3. Create a php password hash with [password_hash](https://www.php.net/manual/en/function.password-hash.php) and paste the resulting hash in the `proxy_secret` property.
   3. Start the docker run:
      * production version:
        ```sh
        docker compose up -d
        ```
      * **or** development version (mounts repository into the container and doesn't verify tls for local setups):
        ```sh
        docker compose -f docker-compose.yml -f docker-compose-local.yml up -d --build
        ```


<!-- USAGE EXAMPLES -->
## Usage

Once docker is running, you can make API calls from arbitrary scripts/sources.
You can use the endpoints for the different scenarios (e.g. `/scenarios/jenkins.php`) or the generic one at `/index.php`.
For authentication against your proxy api, you have to add the header `X-SECRET` with the plaintext password used while creating the php password hash during the environment setup as the header's value.
Further payload depends on the given scenario. The generic endpoint expects the text as a POST parameter, whereas the Jenkins scenario expects a json encoded body with the required data. Check the code for your use cases and/or add further ones.



<!-- ROADMAP -->
## Roadmap

* feel free to contribute further endpoints or improve existing ones for your required services


<!-- LICENSE -->
## License

Distributed under the GNU Affero General Public License. See [LICENSE](./LICENSE) for more information.



<!-- CONTACT -->
## Contact

Lucas Roth - lucas@roth-familie.eu

Project Link: https://github.com/Dherlou/alexa-tts



<!-- ACKNOWLEDGEMENTS -->
## Acknowledgements

### Latest version

Thanks to [VoiceMonkey](https://voicemonkey.io/) for providing such a well working Alexa enhancement. Check out their service for more features and integrations.

### Old version

This proxy previously used the Alexa skills [Text Vorlesen](https://www.amazon.de/Michael-Dworkin-Text-vorlesen/dp/B09MW253S4) and [Webhook Routine Trigger](https://www.amazon.de/Michael-Dworkin-Webhook-Routine-Trigger/dp/B09RGPYHLL) developed and provided by Michael Dworkin. They have been working flawlessly until their retirements.
