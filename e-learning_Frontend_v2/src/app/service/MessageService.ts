import { Injectable } from "@angular/core";
import { Router } from "@angular/router";
import { CommonService } from "./CommonService";

@Injectable({
  providedIn: 'root'
})

export class MessageService {
  constructor(private httpService: CommonService, private router: Router) { }

  getMessageRoom() {
    return this.httpService.getRequest(`message`);
  }

  createMessage(item: any) {
    return this.httpService.postRequest(`message`, item);
  }
}