package com.example

import akka.http.scaladsl.Http
import akka.http.scaladsl.model._
import akka.http.scaladsl.unmarshalling.Unmarshal
import akka.http.scaladsl.server.Directives._
import akka.http.scaladsl.model.StatusCodes
import akka.http.scaladsl.server.Route

import scala.concurrent.Future
import akka.actor.typed.ActorRef
import akka.actor.typed.ActorSystem
import akka.actor.typed.scaladsl.AskPattern._
import akka.util.Timeout

class ApiRoutes()(implicit val system: ActorSystem[_]) {

  import akka.http.scaladsl.marshallers.sprayjson.SprayJsonSupport._
  import system.executionContext

  private implicit val timeout: Timeout = Timeout.create(system.settings.config.getDuration("my-app.routes.ask-timeout"))

  def sendRequest(method: String): Future[String] = {
    val request = HttpRequest(HttpMethod.custom(method), uri = "http://python:8080")
    Http().singleRequest(request).flatMap { response =>
      Unmarshal(response.entity).to[String]
    }
  }

  val apiRoutes: Route =
    concat(
      pathSingleSlash {
        get {
          parameter("method".?) { maybeMethod =>
            val method = maybeMethod.getOrElse("GET")
            onSuccess(sendRequest(method)) { response =>
              complete(HttpEntity(ContentTypes.`text/html(UTF-8)`, response))
            }
          }
        }
      },
      pathPrefix("static") {
          getFromDirectory("static")
      }
    )
}
